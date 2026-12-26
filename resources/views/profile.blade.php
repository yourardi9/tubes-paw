@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Akun</h5>
                        <span class="badge bg-primary">{{ $user->isAdmin() ? 'Admin / Pengelola' : 'Penghuni Kos' }}</span>
                    </div>
                    <div class="card-body p-4">
                        @if($activeTenant)
                            <div class="alert alert-info d-flex align-items-center gap-3">
                                <i class="bi bi-door-open-fill fs-3"></i>
                                <div>
                                    <div class="fw-semibold">Kamar Aktif: {{ $activeTenant->room->room_number }} ({{ $activeTenant->room->roomType->name }})</div>
                                    <div class="small">Masuk sejak {{ $activeTenant->check_in_date->format('d M Y') }} &bull; Sewa {{ $activeTenant->room->formatted_price }}/bulan</div>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Nama Lengkap</label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone">No. HP / WhatsApp</label>
                                    <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <hr class="my-4">
                            <h6 class="fw-bold mb-3">Ubah Password (Opsional)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="password">Password Baru</label>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah">
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
