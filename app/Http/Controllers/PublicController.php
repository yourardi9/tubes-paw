<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class PublicController extends Controller
{
    /**
     * Display the public landing page and room catalog.
     */
    public function index(Request $request): View
    {
        $query = Room::with('roomType')->orderBy('floor')->orderBy('room_number');

        if ($request->filled('type')) {
            $query->where('room_type_id', $request->integer('type'));
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), ['tersedia', 'terisi', 'perbaikan'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($sub) use ($search): void {
                $sub->where('room_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('roomType', function ($typeQuery) use ($search): void {
                        $typeQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $rooms = $query->get();
        $roomTypes = RoomType::withCount([
            'rooms',
            'rooms as available_rooms_count' => fn ($q) => $q->where('status', 'tersedia'),
        ])->get();

        $publicAnnouncements = Announcement::currentlyActive()
            ->where('is_public', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'tersedia')->count(),
            'starting_price' => Room::min('price') ?? 0,
        ];

        return view('public.index', [
            'pageTitle' => 'Kos Singgahpai - Hunian Nyaman & Strategis',
            'rooms' => $rooms,
            'roomTypes' => $roomTypes,
            'publicAnnouncements' => $publicAnnouncements,
            'stats' => $stats,
        ]);
    }

    /**
     * Display room detail and booking form.
     */
    public function showRoom(Room $room): View
    {
        $room->load('roomType');

        $otherRooms = Room::with('roomType')
            ->where('id', '!=', $room->id)
            ->where('status', 'tersedia')
            ->take(3)
            ->get();

        return view('public.room-detail', [
            'pageTitle' => 'Kamar '.$room->room_number.' - Kos Singgahpai',
            'room' => $room,
            'otherRooms' => $otherRooms,
        ]);
    }

    /**
     * Store a new room booking request from the public catalog.
     */
    public function storeBooking(Request $request): RedirectResponse
    {
        $messages = [
            'required' => ':Attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'after_or_equal' => 'Tanggal masuk minimal hari ini.',
            'mimes' => 'File KTP harus berupa JPG, PNG, atau PDF.',
            'max' => 'Ukuran file KTP maksimal 2 MB.',
        ];

        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'applicant_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:25'],
            'id_card_number' => ['nullable', 'string', 'max:30'],
            'origin_address' => ['nullable', 'string', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'max:50'],
            'planned_check_in' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:36'],
            'ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], $messages);

        $room = Room::findOrFail($validated['room_id']);
        if ($room->status !== 'tersedia') {
            Alert::warning('Kamar Tidak Tersedia', 'Maaf, kamar ini sedang terisi atau dalam perbaikan. Silakan pilih kamar lain.');

            return back()->withInput();
        }

        $ktpOriginal = null;
        $ktpEncrypted = null;
        if ($request->hasFile('ktp')) {
            $file = $request->file('ktp');
            $ktpOriginal = $file->getClientOriginalName();
            $ktpEncrypted = $file->hashName();
            $file->store('ktp_files', 'local');
        }

        $bookingCode = 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        while (Booking::where('booking_code', $bookingCode)->exists()) {
            $bookingCode = 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        }

        Booking::create([
            'booking_code' => $bookingCode,
            'room_id' => $room->id,
            'applicant_name' => $validated['applicant_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'id_card_number' => $validated['id_card_number'] ?? null,
            'origin_address' => $validated['origin_address'] ?? null,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
            'planned_check_in' => $validated['planned_check_in'],
            'duration_months' => $validated['duration_months'],
            'ktp_original_filename' => $ktpOriginal,
            'ktp_encrypted_filename' => $ktpEncrypted,
            'notes' => $validated['notes'] ?? null,
            'status' => 'menunggu',
        ]);

        Alert::success('Pengajuan Terkirim', "Kode booking Anda: {$bookingCode}. Simpan kode ini untuk memantau status konfirmasi admin.");

        return redirect()->route('public.booking.check', ['code' => $bookingCode]);
    }

    /**
     * Check booking status by booking code or email.
     */
    public function checkBooking(Request $request): View
    {
        $bookings = collect();
        $code = trim((string) $request->query('code', ''));
        $email = trim((string) $request->query('email', ''));

        if ($code !== '' || $email !== '') {
            $query = Booking::with('room.roomType')->orderByDesc('created_at');

            if ($code !== '') {
                $query->where('booking_code', $code);
            }

            if ($email !== '') {
                $query->where('email', $email);
            }

            $bookings = $query->get();
        }

        return view('public.check-booking', [
            'pageTitle' => 'Cek Status Booking - Kos Singgahpai',
            'bookings' => $bookings,
            'code' => $code,
            'email' => $email,
        ]);
    }
}
