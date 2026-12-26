<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    /**
     * Show the authenticated user's profile page.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $activeTenant = $user->activeTenant()->with('room.roomType')->first();

        return view('profile', [
            'pageTitle' => 'Profil Saya',
            'user' => $user,
            'activeTenant' => $activeTenant,
        ]);
    }

    /**
     * Update the authenticated user's profile details and optional password.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($user->activeTenant) {
            $user->activeTenant->update([
                'name' => $user->name,
                'phone' => $user->phone ?? $user->activeTenant->phone,
            ]);
        }

        Alert::success('Berhasil', 'Profil Anda berhasil diperbarui.');

        return redirect()->route('profile');
    }
}
