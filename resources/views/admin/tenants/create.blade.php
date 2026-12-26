
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h3>Tambah Penghuni</h3>
        <p class="text-muted">Masukkan informasi penghuni baru.</p>
    </div>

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
            <form action="{{ route('admin.tenants.store') }}" method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor KTP</label>
                        <input type="text" name="id_card_number" class="form-control"
                               value="{{ old('id_card_number') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kamar</label>
                        <select name="room_id" class="form-select" required>
                            <option value="">-- Pilih Kamar --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}"
                                    @selected(old('room_id') == $room->id)>
                                    {{ $room->room_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="check_in_date" class="form-control"
                               value="{{ old('check_in_date') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date" name="check_out_date" class="form-control"
                               value="{{ old('check_out_date') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kontak Darurat</label>
                        <input type="text" name="emergency_contact" class="form-control"
                               value="{{ old('emergency_contact') }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Alamat Asal</label>
                        <textarea name="origin_address" class="form-control"
                                  rows="2">{{ old('origin_address') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control"
                                  rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Upload KTP (opsional)</label>
                        <input type="file" name="ktp" class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf">
                    </div>
                    <div class="col-md-6 mb-3">
                        <input type="hidden" name="create_account" value="0">
                        <label class="form-check">
                            <input type="checkbox" name="create_account" value="1" class="form-check-input" @checked(old('create_account', true))>
                            <span class="form-check-label">Buat akun penghuni jika belum ada</span>
                        </label>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password akun baru (opsional)</label>
                        <input type="password" name="account_password" class="form-control" minlength="6" autocomplete="new-password">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.tenants.index') }}"
                       class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
