<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class ComplaintController extends Controller
{
    public function index(): View
    {
        $counts = [
            'diajukan' => Complaint::where('status', 'diajukan')->count(),
            'diproses' => Complaint::where('status', 'diproses')->count(),
            'selesai' => Complaint::where('status', 'selesai')->count(),
        ];

        return view('admin.complaints.index', [
            'pageTitle' => 'Keluhan & Perbaikan',
            'counts' => $counts,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        $complaints = Complaint::with(['room', 'tenant', 'reporter'])
            ->select('complaints.*');

        return datatables()->of($complaints)
            ->addIndexColumn()
            ->addColumn('room_number', fn (Complaint $c): string =>
                $c->room->room_number ?? '-')
            ->addColumn('reporter_name', fn (Complaint $c): string =>
                $c->tenant->name ?? $c->reporter->name ?? '-')
            ->addColumn('created_label', fn (Complaint $c): string =>
                $c->created_at?->format('d M Y') ?? '-')
            ->addColumn('status_badge', function (Complaint $c): string {
                $map = [
                    'diajukan' => ['bg-danger', 'Diajukan'],
                    'diproses' => ['bg-warning text-dark', 'Diproses'],
                    'selesai' => ['bg-success', 'Selesai'],
                ];

                [$class, $label] = $map[$c->status]
                    ?? ['bg-secondary', ucfirst($c->status)];

                return '<span class="badge '.$class.'">'.$label.'</span>';
            })
            ->addColumn('actions', fn (Complaint $c): string =>
                view('admin.complaints.actions', compact('c'))->render())
            ->rawColumns(['status_badge', 'actions'])
            ->toJson();
    }

    public function create(): View
    {
        $rooms = Room::with('activeTenant')
            ->orderBy('room_number')->get();

        return view('admin.complaints.create', [
            'pageTitle' => 'Catat Keluhan / Perbaikan',
            'rooms' => $rooms,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'category' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:diajukan,diproses,selesai'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'admin_response' => ['nullable', 'string'],
        ]);

        $room = Room::with('activeTenant')
            ->findOrFail($validated['room_id']);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('complaints', 'public')
            : null;

        Complaint::create([
            'ticket_number' => 'KLP-'.now()->format('Ym').'-'.strtoupper(Str::random(4)),
            'room_id' => $room->id,
            'tenant_id' => $room->activeTenant?->id,
            'reported_by_user_id' => $request->user()->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'photo' => $photoPath,
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
            'resolved_at' => $validated['status'] === 'selesai' ? now() : null,
        ]);

        Alert::success('Berhasil', 'Laporan keluhan/perbaikan berhasil dicatat.');

        return redirect()->route('admin.complaints.index');
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['room.roomType', 'tenant', 'reporter']);

        return view('admin.complaints.show', [
            'pageTitle' => 'Detail Keluhan '.$complaint->ticket_number,
            'complaint' => $complaint,
        ]);
    }

    public function updateStatus(
        Request $request,
        Complaint $complaint
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:diajukan,diproses,selesai'],
            'admin_response' => ['nullable', 'string'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response']
                ?? $complaint->admin_response,
            'resolved_at' => $validated['status'] === 'selesai'
                ? ($complaint->resolved_at ?? now()) : null,
        ]);

        Alert::success('Berhasil', 'Status keluhan berhasil diperbarui.');

        return redirect()->route('admin.complaints.show', $complaint);
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        if ($complaint->photo) {
            Storage::disk('public')->delete($complaint->photo);
        }

        $complaint->delete();

        Alert::success('Berhasil', 'Keluhan berhasil dihapus.');

        return redirect()->route('admin.complaints.index');
    }
}
