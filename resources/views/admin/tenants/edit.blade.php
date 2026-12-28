
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Edit Data Penghuni</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.tenants.update', $tenant) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $tenant->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $tenant->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $tenant->phone) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor KTP</label>
                    <input type="text" name="id_card_number" class="form-control"
                           value="{{ old('id_card_number', $tenant->id_card_number) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kamar</label>
                    <select name="room_id" class="form-select" required>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}"
                                @selected(old('room_id', $tenant->room_id) == $room->id)>
                                {{ $room->room_number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="check_in_date" class="form-control"
                           value="{{ old('check_in_date', $tenant->check_in_date?->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Keluar</label>
                    <input type="date" name="check_out_date" class="form-control"
                           value="{{ old('check_out_date', $tenant->check_out_date?->format('Y-m-d')) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kontak Darurat</label>
                    <input type="text" name="emergency_contact" class="form-control"
                           value="{{ old('emergency_contact', $tenant->emergency_contact) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Asal</label>
                    <textarea name="origin_address" class="form-control">{{ old('origin_address', $tenant->origin_address) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control">{{ old('notes', $tenant->notes) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload KTP Baru (opsional)</label>
                    <input type="file" name="ktp" class="form-control"
                           accept=".jpg,.jpeg,.png,.pdf">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" @selected(old('status', $tenant->status) === 'aktif')>Aktif</option>
                        <option value="keluar" @selected(old('status', $tenant->status) === 'keluar')>Keluar</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.tenants.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
