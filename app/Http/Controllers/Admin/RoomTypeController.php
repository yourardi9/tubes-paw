<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of room types.
     */
    public function index(): View
    {
        $roomTypes = RoomType::withCount('rooms')
            ->orderBy('base_price')
            ->get();

        return view('admin.room_types.index', [
            'pageTitle' => 'Tipe Kamar',
            'roomTypes' => $roomTypes,
        ]);
    }

    /**
     * Show the form for creating a new room type.
     */
    public function create(): View
    {
        return view('admin.room_types.create', [
            'pageTitle' => 'Tambah Tipe Kamar',
        ]);
    }

    /**
     * Store a newly created room type.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:room_types,name'],
            'base_price' => ['required', 'integer', 'min:100000'],
            'facilities' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $facilitiesArray = array_values(array_filter(
            array_map('trim', explode(',', $validated['facilities']))
        ));

        RoomType::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'base_price' => $validated['base_price'],
            'facilities' => $facilitiesArray,
            'description' => $validated['description'] ?? null,
        ]);

        Alert::success('Berhasil', 'Tipe kamar berhasil ditambahkan.');

        return redirect()->route('admin.room-types.index');
    }

    /**
     * Show the form for editing the specified room type.
     */
    public function edit(RoomType $roomType): View
    {
        return view('admin.room_types.edit', [
            'pageTitle' => 'Edit Tipe Kamar',
            'roomType' => $roomType,
        ]);
    }

    /**
     * Update the specified room type.
     */
    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:room_types,name,'.$roomType->id],
            'base_price' => ['required', 'integer', 'min:100000'],
            'facilities' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $facilitiesArray = array_values(array_filter(
            array_map('trim', explode(',', $validated['facilities']))
        ));

        $roomType->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'base_price' => $validated['base_price'],
            'facilities' => $facilitiesArray,
            'description' => $validated['description'] ?? null,
        ]);

        Alert::success('Berhasil', 'Tipe kamar berhasil diperbarui.');

        return redirect()->route('admin.room-types.index');
    }

    /**
     * Remove the specified room type if it has no rooms.
     */
    public function destroy(RoomType $roomType): RedirectResponse
    {
        if ($roomType->rooms()->exists()) {
            Alert::warning(
                'Tidak Dapat Dihapus',
                'Tipe kamar masih digunakan oleh beberapa kamar.'
            );

            return back();
        }

        $roomType->delete();

        Alert::success('Berhasil', 'Tipe kamar berhasil dihapus.');

        return redirect()->route('admin.room-types.index');
    }
}
