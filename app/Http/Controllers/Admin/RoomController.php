<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class RoomController extends Controller
{
    /**
     * Display the room management listing.
     */
    public function index(): View
    {
        return view('admin.rooms.index', [
            'pageTitle' => 'Manajemen Kamar',
        ]);
    }

    /**
     * Provide DataTables JSON data for rooms.
     */
    public function getData(Request $request): JsonResponse
    {
        $rooms = Room::with(['roomType', 'activeTenant'])
            ->select('rooms.*');

        return datatables()->of($rooms)
            ->addIndexColumn()
            ->addColumn('room_type_name', fn (Room $room): string => $room->roomType->name ?? '-')
            ->addColumn('formatted_price', fn (Room $room): string => $room->formatted_price)
            ->addColumn('active_tenant_name', fn (Room $room): string => $room->activeTenant?->name ?? '-')
            ->addColumn('status_badge', function (Room $room): string {
                $map = [
                    'tersedia' => ['bg-success', 'Tersedia'],
                    'terisi' => ['bg-primary', 'Terisi'],
                    'perbaikan' => ['bg-warning text-dark', 'Perbaikan'],
                ];

                [$class, $label] = $map[$room->status] ?? ['bg-secondary', ucfirst($room->status)];

                return '<span class="badge '.$class.'">'.$label.'</span>';
            })
            ->addColumn('actions', fn (Room $room): string => view('admin.rooms.actions', compact('room'))->render())
            ->rawColumns(['status_badge', 'actions'])
            ->toJson();
    }

    /**
     * Show the form for creating a new room.
     */
    public function create(): View
    {
        return view('admin.rooms.create', [
            'pageTitle' => 'Tambah Kamar',
            'roomTypes' => RoomType::orderBy('base_price')->get(),
        ]);
    }

    /**
     * Store a newly created room.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:20', 'unique:rooms,room_number'],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'size' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:100000'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:50000'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        Room::create($validated);

        Alert::success('Berhasil', 'Data kamar berhasil ditambahkan.');

        return redirect()->route('admin.rooms.index');
    }

    /**
     * Display the specified room along with complete resident history.
     */
    public function show(Room $room): View
    {
        $room->load([
            'roomType',
            'activeTenant',
            'tenants' => fn ($q) => $q->orderByDesc('check_in_date'),
            'complaints' => fn ($q) => $q->with('tenant')->orderByDesc('created_at'),
            'payments' => fn ($q) => $q->with('tenant')->orderByDesc('billing_month')->take(12),
        ]);

        return view('admin.rooms.show', [
            'pageTitle' => 'Detail Kamar '.$room->room_number,
            'room' => $room,
        ]);
    }

    /**
     * Show the form for editing the specified room.
     */
    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', [
            'pageTitle' => 'Edit Kamar '.$room->room_number,
            'room' => $room,
            'roomTypes' => RoomType::orderBy('base_price')->get(),
        ]);
    }

    /**
     * Update the specified room.
     */
    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:20', 'unique:rooms,room_number,'.$room->id],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'size' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:100000'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:50000'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }

            $validated['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room->update($validated);

        Alert::success('Berhasil', 'Data kamar berhasil diperbarui.');

        return redirect()->route('admin.rooms.index');
    }

    /**
     * Delete the specified room if it has no tenant history.
     */
    public function destroy(Room $room): RedirectResponse
    {
        if ($room->tenants()->exists()) {
            Alert::warning(
                'Tidak Dapat Dihapus',
                'Kamar memiliki riwayat penghuni. Ubah status menjadi Perbaikan jika tidak disewakan.'
            );

            return back();
        }

        if ($room->photo) {
            Storage::disk('public')->delete($room->photo);
        }

        $room->delete();

        Alert::success('Berhasil', 'Data kamar berhasil dihapus.');

        return redirect()->route('admin.rooms.index');
    }
}
