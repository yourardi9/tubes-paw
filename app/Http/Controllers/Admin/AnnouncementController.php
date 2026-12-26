<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class AnnouncementController extends Controller
{
    /**
     * Display all announcements.
     */
    public function index(): View
    {
        $announcements = Announcement::with('author')->orderByDesc('created_at')->get();

        return view('admin.announcements.index', [
            'pageTitle' => 'Pengumuman Kos',
            'announcements' => $announcements,
        ]);
    }

    /**
     * Show form to create an announcement.
     */
    public function create(): View
    {
        return view('admin.announcements.create', [
            'pageTitle' => 'Buat Pengumuman Baru',
        ]);
    }

    /**
     * Store a new announcement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'priority' => ['required', 'in:info,penting,darurat'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'priority' => $validated['priority'],
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'is_public' => $request->boolean('is_public', false),
            'published_at' => now(),
        ]);

        Alert::success('Berhasil', 'Pengumuman berhasil dipublikasikan.');

        return redirect()->route('admin.announcements.index');
    }

    /**
     * Show form to edit an announcement.
     */
    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', [
            'pageTitle' => 'Edit Pengumuman',
            'announcement' => $announcement,
        ]);
    }

    /**
     * Update an existing announcement.
     */
    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'priority' => ['required', 'in:info,penting,darurat'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'priority' => $validated['priority'],
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'is_public' => $request->boolean('is_public'),
        ]);

        Alert::success('Berhasil', 'Pengumuman berhasil diperbarui.');

        return redirect()->route('admin.announcements.index');
    }

    /**
     * Delete an announcement.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        Alert::success('Berhasil', 'Pengumuman berhasil dihapus.');

        return redirect()->route('admin.announcements.index');
    }
}
