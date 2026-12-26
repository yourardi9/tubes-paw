
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h3>Data Booking</h3>
        <p class="text-muted">Kelola permintaan booking kamar dari calon penghuni.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Booking</th>
                            <th>Nama Pemohon</th>
                            <th>Kamar</th>
                            <th>Email</th>
                            <th>Tanggal Masuk</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Dokumen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $booking->booking_code }}</td>
                                <td>{{ $booking->applicant_name }}</td>
                                <td>{{ $booking->room->room_number ?? '-' }}</td>
                                <td>{{ $booking->email }}</td>
                                <td>{{ $booking->planned_check_in?->format('d-m-Y') ?? '-' }}</td>
                                <td>{{ $booking->duration_months }} bulan</td>
                                <td>
                                    @php
                                        $badge = match($booking->status) {
                                            'menunggu' => 'warning',
                                            'disetujui' => 'success',
                                            'ditolak' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($booking->ktp_encrypted_filename)
                                        <a href="{{ route('admin.bookings.downloadKtp', $booking) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Download KTP
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($booking->status === 'menunggu')
                                        <form action="{{ route('admin.bookings.approve', $booking) }}"
                                              method="POST" class="mb-1"
                                              onsubmit="return confirm('Setujui booking ini?')">
                                            @csrf
                                            <button class="btn btn-sm btn-success">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.bookings.reject', $booking) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tolak booking ini?')">
                                            @csrf
                                            <input type="text" name="admin_notes"
                                                   class="form-control form-control-sm mb-1"
                                                   placeholder="Alasan penolakan" required>
                                            <button class="btn btn-sm btn-danger">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">Sudah diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    Belum ada data booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
