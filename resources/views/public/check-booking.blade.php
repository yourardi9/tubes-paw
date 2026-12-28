
@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Cek Status Booking</h3>

                    <form action="{{ route('public.booking.check') }}"
                          method="GET">
                        <div class="mb-3">
                            <label class="form-label">Kode Booking</label>
                            <input name="code" class="form-control"
                                   value="{{ $code ?? '' }}"
                                   placeholder="Contoh: BK-20261226-ABCD">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Pemohon</label>
                            <input type="email" name="email"
                                   class="form-control"
                                   value="{{ $email ?? '' }}"
                                   placeholder="Email saat mendaftar">
                        </div>

                        <button class="btn btn-primary">
                            Periksa Status
                        </button>
                    </form>

                    @if(($code ?? '') !== '' || ($email ?? '') !== '')
                        <hr>
                        <h5 class="fw-bold">Hasil Pencarian</h5>

                        @forelse($bookings as $booking)
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $booking->booking_code }}</strong>

                                    <span class="badge
                                        {{ $booking->status === 'disetujui'
                                            ? 'bg-success'
                                            : ($booking->status === 'ditolak'
                                                ? 'bg-danger'
                                                : 'bg-warning text-dark') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>

                                <p class="mb-1 mt-2">
                                    Nama: {{ $booking->applicant_name }}
                                </p>
                                <p class="mb-1">
                                    Kamar: {{ $booking->room->room_number ?? '-' }}
                                </p>
                                <p class="mb-1">
                                    Tanggal masuk:
                                    {{ $booking->planned_check_in->format('d M Y') }}
                                </p>

                                @if($booking->admin_notes)
                                    <div class="alert alert-info mt-2 mb-0">
                                        Catatan admin: {{ $booking->admin_notes }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="alert alert-warning mt-3">
                                Data booking tidak ditemukan.
                            </div>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
