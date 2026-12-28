@extends('layouts.app')

@section('content')
<div class="container my-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Pengelola Kos</h3>
            <p class="text-muted mb-0">
                Ringkasan okupansi kamar, pemasukan bulanan,
                booking, dan keluhan penghuni.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.rooms.create') }}"
               class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kamar
            </a>

            <a href="{{ route('admin.payments.index') }}"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-cash-coin me-1"></i> Kelola Tagihan
            </a>

            <a href="{{ route('admin.announcements.create') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-megaphone me-1"></i> Buat Pengumuman
            </a>
        </div>
    </div>

    {{-- Pengumuman --}}
    @if($announcements->isNotEmpty())
        <div class="mb-4">
            @foreach($announcements as $item)
                @php
                    $alertClass = match($item->priority) {
                        'darurat' => 'alert-danger',
                        'penting' => 'alert-warning',
                        default => 'alert-info',
                    };
                @endphp

                <div class="alert {{ $alertClass }} border-0 shadow-sm rounded-3 d-flex justify-content-between align-items-start gap-3 mb-2">
                    <div class="d-flex gap-2">
                        <i class="bi bi-megaphone-fill fs-5 mt-1"></i>
                        <div>
                            <div class="fw-bold">{{ $item->title }}</div>
                            <div class="small">{{ $item->content }}</div>
                        </div>
                    </div>

                    <span class="badge bg-dark bg-opacity-25 text-dark text-uppercase">
                        {{ $item->priority }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Statistik Dashboard --}}
    <div class="row g-3 mb-4">

        {{-- <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">
                            Tingkat Okupansi
                        </span>
                        <i class="bi bi-pie-chart-fill text-primary fs-5"></i>
                    </div>

                    <div class="fs-2 fw-bold">
                        {{ $stats['occupancy_rate'] }}%
                    </div>

                    <div class="small text-muted">
                        {{ $stats['occupied_rooms'] }} terisi /
                        {{ $stats['available_rooms'] }} tersedia
                        ({{ $stats['total_rooms'] }} total)
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">
                            Pemasukan Bulan Ini
                        </span>
                        <i class="bi bi-wallet2 text-success fs-5"></i>
                    </div>

                    <div class="fs-3 fw-bold text-success">
                        Rp {{ number_format($stats['monthly_income'], 0, ',', '.') }}
                    </div>

                    <div class="small text-muted">
                        {{ $stats['pending_verifications'] }} menunggu verifikasi
                        &bull;
                        {{ $stats['unpaid_payments'] }} belum lunas
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">
                            Penghuni & Booking
                        </span>
                        <i class="bi bi-people-fill text-info fs-5"></i>
                    </div>

                    <div class="fs-2 fw-bold">
                        {{ $stats['active_tenants'] }}
                        <small class="fs-6 fw-normal text-muted">Aktif</small>
                    </div>

                    <div class="small text-muted">
                        <a href="{{ route('admin.bookings.index') }}"
                           class="text-decoration-none">
                            {{ $stats['pending_bookings'] }} pengajuan booking menunggu
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">
                            Keluhan / Perbaikan
                        </span>
                        <i class="bi bi-tools text-warning fs-5"></i>
                    </div>

                    <div class="fs-2 fw-bold text-warning">
                        {{ $stats['open_complaints'] }}
                    </div>

                    <div class="small text-muted">
                        <a href="{{ route('admin.complaints.index') }}"
                           class="text-decoration-none">
                            Tiket diajukan / diproses
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik Dashboard --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-bar-chart-line me-2 text-primary"></i>
                        Grafik Pemasukan per Bulan (6 Bulan Terakhir)
                    </h6>
                </div>

                <div class="card-body">
                    <canvas id="incomeChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>
                        Tingkat Hunian Kamar
                    </h6>
                </div>

                <div class="card-body d-flex flex-column justify-content-center">
                    <canvas id="occupancyChart" height="220"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- Booking dan Keluhan --}}
    <div class="row g-4">

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Pengajuan Booking Menunggu</h6>

                    <a href="{{ route('admin.bookings.index') }}"
                       class="btn btn-sm btn-outline-primary">
                        Semua Booking
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Pemohon</th>
                                    <th>Kamar</th>
                                    <th>Rencana Masuk</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($recentBookings as $booking)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $booking->applicant_name }}
                                            </div>
                                            <div class="small text-muted">
                                                {{ $booking->phone }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge bg-primary-subtle text-primary">
                                                {{ $booking->room->room_number }}
                                            </span>
                                        </td>

                                        <td class="small">
                                            {{ $booking->planned_check_in->format('d M Y') }}
                                        </td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.bookings.index') }}"
                                               class="btn btn-sm btn-outline-primary">
                                                Tinjau
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Tidak ada pengajuan booking menunggu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Keluhan & Perbaikan Aktif</h6>

                    <a href="{{ route('admin.complaints.index') }}"
                       class="btn btn-sm btn-outline-primary">
                        Semua Keluhan
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kamar</th>
                                    <th>Masalah</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($recentComplaints as $complaint)
                                    <tr>
                                        <td>
                                            <span class="badge bg-dark-subtle text-dark">
                                                {{ $complaint->room->room_number }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $complaint->title }}
                                            </div>
                                            <div class="small text-muted">
                                                {{ $complaint->category }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge {{ $complaint->status === 'diajukan' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                {{ ucfirst($complaint->status) }}
                                            </span>
                                        </td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.complaints.show', $complaint) }}"
                                               class="btn btn-sm btn-outline-secondary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Semua keluhan telah selesai ditangani.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    const incomeCanvas = document.getElementById('incomeChart');

    if (incomeCanvas) {
        new window.Chart(incomeCanvas, {
            type: 'bar',
            data: {
                labels: @json($incomeLabels),
                datasets: [{
                    label: 'Pemasukan Sewa (Rp)',
                    data: @json($incomeValues),
                    backgroundColor: 'rgba(13, 110, 253, 0.75)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) =>
                                'Rp ' + Number(value).toLocaleString('id-ID'),
                        },
                    },
                },
            },
        });
    }

    const occupancyCanvas = document.getElementById('occupancyChart');

    if (occupancyCanvas) {
        new window.Chart(occupancyCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Terisi', 'Tersedia', 'Perbaikan'],
                datasets: [{
                    data: [
                        {{ $stats['occupied_rooms'] }},
                        {{ $stats['available_rooms'] }},
                        {{ $stats['maintenance_rooms'] }},
                    ],
                    backgroundColor: ['#0d6efd', '#198754', '#ffc107'],
                }],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });
    }
</script>
@endpush
