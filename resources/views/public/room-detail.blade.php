
@extends('layouts.app')

@section('content')
<div class="container my-4">
    <a href="{{ route('public.home') }}" class="btn btn-outline-secondary mb-3">
        Kembali ke Katalog
    </a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                

                <div class="card-body p-4">
                    <h2 class="fw-bold">Kamar {{ $room->room_number }}</h2>
                    <span class="badge bg-primary">
                        {{ $room->type }}
                    </span>

                    <h3 class="text-primary mt-3">
                        {{ $room->formatted_price }}/bulan
                    </h3>

                    <p>Status: <strong>{{ ucfirst($room->status) }}</strong></p>

                    <h5>Deskripsi</h5>
                    <p>{{ $room->description ?: '-' }}</p>

                    <h5>Fasilitas</h5>
                    @foreach($room->facilityList() as $facility)
                        <span class="badge bg-light text-dark border">
                            {{ $facility }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ajukan Booking Kamar</h5>

                    @if($room->status !== 'tersedia')
                        <div class="alert alert-warning">
                            Kamar ini belum tersedia untuk booking.
                        </div>
                    @else
                        <form action="{{ route('public.booking.store') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="room_id"
                                   value="{{ $room->id }}">

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap *</label>
                                <input name="applicant_name"
                                       class="form-control" required
                                       value="{{ old('applicant_name') }}">
                                @error('applicant_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email"
                                       class="form-control" required
                                       value="{{ old('email') }}">
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor WhatsApp *</label>
                                <input name="phone" class="form-control"
                                       required value="{{ old('phone') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor KTP</label>
                                <input name="id_card_number" class="form-control" value="{{ old('id_card_number') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat Asal</label>
                                <input name="origin_address" class="form-control" value="{{ old('origin_address') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kontak Darurat</label>
                                <input name="emergency_contact" class="form-control" value="{{ old('emergency_contact') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Masuk *</label>
                                <input type="date" name="planned_check_in"
                                       class="form-control"
                                       min="{{ today()->toDateString() }}" value="{{ old('planned_check_in') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Durasi (bulan) *</label>
                                <input type="number" name="duration_months"
                                       class="form-control" min="1" max="36"
                                       value="{{ old('duration_months', 1) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload KTP</label>
                                <input type="file" name="ktp"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.pdf">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan</label>
                                <textarea name="notes"
                                          class="form-control">{{ old('notes') }}</textarea>
                            </div>

                            <button class="btn btn-primary w-100">
                                Kirim Pengajuan Booking
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
