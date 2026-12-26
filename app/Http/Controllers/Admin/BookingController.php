<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use App\Support\KtpFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['room', 'reviewer'])
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 1 WHEN 'disetujui' THEN 2 ELSE 3 END")
            ->orderByDesc('created_at');
        $status = $request->string('status')->toString();
        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        return view('admin.bookings.index', [
            'pageTitle' => 'Pengajuan Booking',
            'bookings' => $query->paginate(20)->withQueryString(),
            'filterStatus' => $status,
        ]);
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate(['admin_notes' => ['nullable', 'string', 'max:500']]);

        DB::transaction(function () use ($request, $booking, $validated): void {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            if ($booking->status !== 'menunggu') {
                throw ValidationException::withMessages(['booking' => 'Booking sudah diproses.']);
            }
            $room = Room::lockForUpdate()->findOrFail($booking->room_id);
            if ($room->status !== 'tersedia' || $room->activeTenant()->exists()) {
                throw ValidationException::withMessages(['booking' => 'Kamar sudah terisi atau dalam perawatan.']);
            }

            $user = User::firstOrCreate(['email' => $booking->email], [
                'name' => $booking->applicant_name,
                'phone' => $booking->phone,
                'role' => 'penghuni',
                'password' => Hash::make('penghuni123'),
            ]);
            if (! $user->isTenant()) {
                throw ValidationException::withMessages(['booking' => 'Email sudah digunakan akun dengan peran lain.']);
            }
            $tenant = Tenant::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'name' => $booking->applicant_name,
                'email' => $booking->email,
                'phone' => $booking->phone,
                'id_card_number' => $booking->id_card_number,
                'origin_address' => $booking->origin_address,
                'emergency_contact' => $booking->emergency_contact,
                'ktp_original_filename' => $booking->ktp_original_filename,
                'ktp_encrypted_filename' => $booking->ktp_encrypted_filename,
                'check_in_date' => $booking->planned_check_in,
                'status' => 'aktif',
                'notes' => 'Disetujui dari booking '.$booking->booking_code,
            ]);
            $room->update(['status' => 'terisi']);
            $checkIn = $booking->planned_check_in;
            Payment::create([
                'tenant_id' => $tenant->id,
                'room_id' => $room->id,
                'invoice_number' => 'INV-'.$checkIn->format('Ym').'-'.$tenant->id,
                'billing_month' => $checkIn->format('Y-m'),
                'amount' => $room->price,
                'due_date' => $checkIn->copy()->addDays(7),
                'status' => 'belum_bayar',
                'notes' => 'Tagihan bulan pertama (Booking '.$booking->booking_code.')',
            ]);
            $booking->update([
                'status' => 'disetujui',
                'admin_notes' => $validated['admin_notes'] ?? 'Disetujui.',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.bookings.index')->with('success', 'Booking disetujui dan tagihan awal dibuat.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate(['admin_notes' => ['required', 'string', 'max:500']]);
        $updated = Booking::whereKey($booking->id)->where('status', 'menunggu')->update([
            'status' => 'ditolak',
            'admin_notes' => $validated['admin_notes'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('admin.bookings.index')->with(
            $updated ? 'success' : 'error', $updated ? 'Booking ditolak.' : 'Booking sudah diproses.'
        );
    }

    public function downloadKtp(Booking $booking): StreamedResponse
    {
        abort_unless($booking->ktp_encrypted_filename, 404);

        return KtpFiles::download($booking->ktp_encrypted_filename, $booking->ktp_original_filename, $booking->applicant_name);
    }
}
