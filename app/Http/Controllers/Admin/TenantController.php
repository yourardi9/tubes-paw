<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use App\Support\KtpFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TenantController extends Controller
{
    public function index(): View
    {
        return view('admin.tenants.index', [
            'pageTitle' => 'Manajemen Penghuni',
            'tenants' => Tenant::with('room')->orderByDesc('created_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.tenants.create', [
            'pageTitle' => 'Tambah Penghuni Baru',
            'rooms' => Room::where('status', 'tersedia')->whereDoesntHave('activeTenant')->orderBy('room_number')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules() + [
            'create_account' => ['nullable', 'boolean'],
            'account_password' => ['nullable', 'string', 'min:6'],
        ]);
        $files = [];
        try {
            DB::transaction(function () use ($request, $data, &$files): void {
                $room = Room::lockForUpdate()->findOrFail($data['room_id']);
                if ($room->status !== 'tersedia' || $room->activeTenant()->exists()) {
                    throw ValidationException::withMessages(['room_id' => 'Kamar tidak tersedia.']);
                }
                $user = User::where('email', $data['email'])->first();
                if ($user && ! $user->isTenant()) {
                    throw ValidationException::withMessages(['email' => 'Email digunakan akun dengan peran lain.']);
                }
                if (! $user && ($data['create_account'] ?? true)) {
                    $user = User::create([
                        'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
                        'role' => 'penghuni', 'password' => Hash::make($data['account_password'] ?? 'penghuni123'),
                    ]);
                }
                if ($request->hasFile('ktp')) {
                    $files = KtpFiles::store($request->file('ktp'));
                }
                unset($data['ktp'], $data['create_account'], $data['account_password']);
                Tenant::create($data + $files + ['user_id' => $user?->id, 'status' => 'aktif']);
                $room->update(['status' => 'terisi']);
            });
        } catch (\Throwable $e) {
            KtpFiles::removeIfUnused($files['ktp_encrypted_filename'] ?? null);
            throw $e;
        }

        return redirect()->route('admin.tenants.index')->with('success', 'Penghuni berhasil ditambahkan.');
    }

    private function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'], 'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'], 'phone' => ['required', 'string', 'max:25'],
            'id_card_number' => ['nullable', 'string', 'max:30'],
            'origin_address' => ['nullable', 'string', 'max:255'], 'emergency_contact' => ['nullable', 'string', 'max:50'],
            'check_in_date' => ['required', 'date'], 'check_out_date' => ['nullable', 'date', 'after_or_equal:check_in_date'],
            'ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'], 'notes' => ['nullable', 'string'],
        ];
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load(['room', 'user']);

        return view('admin.tenants.show', ['pageTitle' => 'Detail Penghuni - '.$tenant->name, 'tenant' => $tenant]);
    }

    public function edit(Tenant $tenant): View
    {
        $rooms = Room::where(function ($query) use ($tenant): void {
            $query->where(function ($available): void {
                $available->where('status', 'tersedia')->whereDoesntHave('activeTenant');
            })->orWhere('id', $tenant->room_id);
        })->orderBy('room_number')->get();

        return view('admin.tenants.edit', ['pageTitle' => 'Edit Penghuni - '.$tenant->name, 'tenant' => $tenant, 'rooms' => $rooms]);
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $data = $request->validate($this->rules() + ['status' => ['required', 'in:aktif,keluar']]);
        $files = [];
        $oldFile = null;
        try {
            DB::transaction(function () use ($request, $tenant, $data, &$files, &$oldFile): void {
                $tenant = Tenant::lockForUpdate()->findOrFail($tenant->id);
                $oldRoomId = $tenant->room_id;
                $rooms = Room::whereIn('id', [$oldRoomId, $data['room_id']])->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $room = $rooms->get((int) $data['room_id']);
                if ($data['status'] === 'aktif' && ($tenant->status !== 'aktif' || (int) $oldRoomId !== (int) $room->id)) {
                    if ($room->status !== 'tersedia' || $room->activeTenant()->exists()) {
                        throw ValidationException::withMessages(['room_id' => 'Kamar tidak tersedia.']);
                    }
                }
                if ($request->hasFile('ktp')) {
                    $oldFile = $tenant->ktp_encrypted_filename;
                    $files = KtpFiles::store($request->file('ktp'));
                }
                unset($data['ktp']);
                $data['check_out_date'] = $data['status'] === 'keluar'
                    ? ($data['check_out_date'] ?? now()->toDateString()) : null;
                if ($data['check_out_date'] && $data['check_out_date'] < $data['check_in_date']) {
                    throw ValidationException::withMessages(['check_out_date' => 'Tanggal keluar sebelum tanggal masuk.']);
                }
                $tenant->update($data + $files);
                foreach ($rooms as $affectedRoom) {
                    $affectedRoom->syncOccupancyStatus();
                }
            });
        } catch (\Throwable $e) {
            KtpFiles::removeIfUnused($files['ktp_encrypted_filename'] ?? null);
            throw $e;
        }
        KtpFiles::removeIfUnused($oldFile);

        return redirect()->route('admin.tenants.index')->with('success', 'Data penghuni diperbarui.');
    }

    public function checkout(Request $request, Tenant $tenant): RedirectResponse
    {
        $data = $request->validate(['check_out_date' => ['nullable', 'date'], 'notes' => ['nullable', 'string']]);
        DB::transaction(function () use ($tenant, $data): void {
            $tenant = Tenant::lockForUpdate()->findOrFail($tenant->id);
            if ($tenant->status === 'keluar') {
                return;
            }
            $room = Room::lockForUpdate()->findOrFail($tenant->room_id);
            $date = $data['check_out_date'] ?? now()->toDateString();
            if ($date < $tenant->check_in_date->toDateString()) {
                throw ValidationException::withMessages(['check_out_date' => 'Tanggal keluar sebelum tanggal masuk.']);
            }
            $tenant->update(['status' => 'keluar', 'check_out_date' => $date, 'notes' => $data['notes'] ?? $tenant->notes]);
            $room->syncOccupancyStatus();
        });

        return redirect()->route('admin.tenants.show', $tenant)->with('success', 'Checkout berhasil diproses.');
    }

    public function downloadKtp(Tenant $tenant): StreamedResponse
    {
        abort_unless($tenant->ktp_encrypted_filename, 404);

        return KtpFiles::download($tenant->ktp_encrypted_filename, $tenant->ktp_original_filename, $tenant->name);
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $filename = $tenant->ktp_encrypted_filename;
        $deleted = DB::transaction(function () use ($tenant): bool {
            $tenant = Tenant::lockForUpdate()->findOrFail($tenant->id);
            $room = Room::lockForUpdate()->findOrFail($tenant->room_id);
            if ($tenant->payments()->exists()) {
                return false;
            }
            $tenant->delete();
            $room->syncOccupancyStatus();

            return true;
        });
        if (! $deleted) {
            return back()->with('error', 'Penghuni memiliki riwayat tagihan. Gunakan checkout untuk menyimpan riwayat.');
        }
        KtpFiles::removeIfUnused($filename);

        return redirect()->route('admin.tenants.index')->with('success', 'Data penghuni dihapus.');
    }
}
