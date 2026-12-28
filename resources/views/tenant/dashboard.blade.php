@extends('layouts.app')

@section('content')
    <div class="container my-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h3 class="fw-bold mb-1">Portal Penghuni</h3>
                <p class="text-muted mb-0">
                    Selamat datang, <strong>{{ Auth::user()->name }}</strong>.
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('tenant.payments') }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-receipt me-1"></i>
                    Tagihan &amp; Upload Bukti Bayar
                </a>

                <a href="{{ route('tenant.complaints') }}"
                   class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-wrench-adjustable me-1"></i>
                    Ajukan Keluhan
                </a>
            </div>
        </div>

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

                    <div class="alert {{ $alertClass }} border-0 shadow-sm rounded-3 d-flex align-items-start gap-3 mb-2">
                        <i class="bi bi-megaphone-fill fs-5 mt-1"></i>
                        <div>
                            <div class="fw-bold">{{ $item->title }}</div>
                            <div class="small">{{ $item->content }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if($tenant && $tenant->room)
            <div class="row g-4 mb-4">

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="mb-0 fw-bold">
                                <i class="bi bi-door-open me-2 text-primary"></i>
                                Informasi Kamar Anda
                            </h6>
                        </div>

                        <div class="card-body">
                            <h4 class="fw-bold text-primary mb-1">
                                Kamar {{ $tenant->room->room_number }}
                            </h4>

                            <div class="text-muted small mb-3">
                                {{ $tenant->room->roomType->name }}
                                &bull; Lantai {{ $tenant->room->floor }}
                                &bull; {{ $tenant->room->size }}
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small">
                                    Biaya Sewa Bulanan
                                </div>
                                <div class="fs-4 fw-bold">
                                    {{ $tenant->room->formatted_price }}
                                </div>
                            </div>

                            <div class="small text-muted mb-3">
                                <strong>Tanggal Masuk:</strong>
                                {{ $tenant->check_in_date->format('d M Y') }}
                            </div>

                            <div class="d-flex flex-wrap gap-1">
                                @foreach(($tenant->room->roomType->facilities ?? []) as $facility)
                                    <span class="badge bg-light text-dark border">
                                        {{ $facility }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">
                                <i class="bi bi-receipt me-2 text-primary"></i>
                                Tagihan Terbaru
                            </h6>

                            <a href="{{ route('tenant.payments') }}"
                               class="btn btn-sm btn-outline-primary">
                                Lihat Semua
                            </a>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Periode</th>
                                        <th>Nominal</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($payments->take(5) as $pay)
                                        @php
                                            $badge = match($pay->status) {
                                                'lunas' => 'bg-success',
                                                'menunggu_verifikasi' => 'bg-warning text-dark',
                                                'ditolak' => 'bg-secondary',
                                                default => 'bg-danger',
                                            };
                                        @endphp

                                        <tr>
                                            <td class="small fw-semibold">
                                                {{ $pay->formatted_billing_month }}
                                            </td>
                                            <td class="small">
                                                {{ $pay->formatted_amount }}
                                            </td>
                                            <td class="small">
                                                {{ $pay->due_date?->format('d M Y') }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $badge }}">
                                                    {{ ucfirst(str_replace('_', ' ', $pay->status)) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                @if($pay->status !== 'lunas')
                                                    <a href="{{ route('tenant.payments') }}"
                                                       class="btn btn-sm btn-primary py-0 px-2 small">
                                                        Bayar
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                Belum ada tagihan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        @else
            <div class="alert alert-warning rounded-4">
                Akun Anda belum terhubung ke kamar aktif saat ini.
                Hubungi pengelola kos untuk informasi lebih lanjut.
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-tools me-2 text-primary"></i>
                    Status Keluhan &amp; Perbaikan Saya
                </h6>

                <a href="{{ route('tenant.complaints') }}"
                   class="btn btn-sm btn-outline-primary">
                    Kelola Keluhan
                </a>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tiket</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggapan Admin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($complaints->take(5) as $comp)
                            <tr>
                                <td class="small fw-semibold">
                                    {{ $comp->ticket_number }}
                                </td>
                                <td class="small">{{ $comp->title }}</td>
                                <td class="small">{{ $comp->category }}</td>
                                <td>
                                    <span class="badge {{ $comp->status === 'selesai' ? 'bg-success' : ($comp->status === 'diproses' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucfirst($comp->status) }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ $comp->admin_response ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada laporan keluhan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
