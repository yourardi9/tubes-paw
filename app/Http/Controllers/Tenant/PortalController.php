<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $tenant = $user->activeTenant()
            ->with(['room.roomType'])->first();

        $announcements = Announcement::currentlyActive()
            ->with('author')
            ->orderByDesc('published_at')
            ->get();

        $payments = $tenant
            ? $tenant->payments()->with('room')
                ->orderByDesc('billing_month')->get()
            : collect();

        $complaints = $tenant
            ? $tenant->complaints()->with('room')
                ->orderByDesc('created_at')->get()
            : $user->complaints()->with('room')
                ->orderByDesc('created_at')->get();

        return view('tenant.dashboard', [
            'pageTitle' => 'Portal Penghuni - Kos Singgahpai',
            'tenant' => $tenant,
            'announcements' => $announcements,
            'payments' => $payments,
            'complaints' => $complaints,
        ]);
    }

    public function payments(Request $request): View
    {
        $tenant = $request->user()->activeTenant()
            ->with('room')->first();

        $payments = $tenant
            ? $tenant->payments()->with('room')
                ->orderByDesc('billing_month')->get()
            : collect();

        return view('tenant.payments', [
            'pageTitle' => 'Tagihan & Riwayat Bayar',
            'tenant' => $tenant,
            'payments' => $payments,
        ]);
    }

    public function uploadProof(
        Request $request,
        Payment $payment
    ): RedirectResponse {
        $tenant = $request->user()->activeTenant;

        if (! $tenant || $payment->tenant_id !== $tenant->id) {
            abort(403, 'Anda tidak berhak mengakses tagihan ini.');
        }

        if ($payment->status === 'lunas') {
            Alert::info('Sudah Lunas', 'Tagihan ini sudah berstatus Lunas.');
            return back();
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_date' => ['required', 'date'],
            'proof_image' => [
                'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($payment->proof_image) {
            Storage::disk('public')->delete($payment->proof_image);
        }

        $path = $request->file('proof_image')
            ->store('payment_proofs', 'public');

        $payment->update([
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'proof_image' => $path,
            'status' => 'menunggu_verifikasi',
            'notes' => $validated['notes'] ?? $payment->notes,
        ]);

        Alert::success('Bukti Terkirim', 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin.');

        return redirect()->route('tenant.payments');
    }

    public function complaints(Request $request): View
    {
        $user = $request->user();
        $tenant = $user->activeTenant()->with('room')->first();

        $complaints = $tenant
            ? $tenant->complaints()->with('room')
                ->orderByDesc('created_at')->get()
            : $user->complaints()->with('room')
                ->orderByDesc('created_at')->get();

        return view('tenant.complaints', [
            'pageTitle' => 'Keluhan & Perbaikan Kamar',
            'tenant' => $tenant,
            'complaints' => $complaints,
        ]);
    }

    public function storeComplaint(Request $request): RedirectResponse
    {
        $user = $request->user();
        $tenant = $user->activeTenant()->with('room')->first();

        if (! $tenant || ! $tenant->room) {
            Alert::warning('Belum Ada Kamar Aktif', 'Akun Anda belum terhubung ke kamar aktif.');
            return back();
        }

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'photo' => [
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'
            ],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('complaints', 'public')
            : null;

        Complaint::create([
            'ticket_number' => 'KLP-'.now()->format('Ym').'-'.strtoupper(Str::random(4)),
            'room_id' => $tenant->room_id,
            'tenant_id' => $tenant->id,
            'reported_by_user_id' => $user->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'photo' => $photoPath,
            'status' => 'diajukan',
        ]);

        Alert::success('Keluhan Terkirim', 'Laporan kerusakan kamar Anda telah dikirim ke pengelola kos.');

        return redirect()->route('tenant.complaints');
    }
}
