@extends('layouts.app')

@section('content')
    <section class="bg-primary text-white py-5">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-light text-primary fw-semibold mb-3 px-3 py-2">
                        <i class="bi bi-geo-alt-fill me-1"></i> Lokasi Strategis Dekat Kampus &amp; Pusat Kota
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Temukan Kamar Kos Nyaman di Kos Singgahpai</h1>
                    <p class="lead opacity-90 mb-4">
                        Hunian bersih, aman 24 jam, Wi-Fi kencang 100 Mbps, dan sistem pembayaran serta keluhan kamar serba online.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#katalog-kamar" class="btn btn-light btn-lg fw-semibold">
                            <i class="bi bi-door-open me-1"></i> Lihat Kamar Tersedia
                        </a>
                        <a href="{{ route('public.booking.check') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-search me-1"></i> Cek Status Booking
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="bg-white text-dark rounded-4 p-3 shadow-sm">
                                <div class="text-muted small">Kamar Tersedia</div>
                                <div class="fs-2 fw-bold text-success">{{ $stats['available_rooms'] }}</div>
                                <div class="small text-muted">dari {{ $stats['total_rooms'] }} total kamar</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white text-dark rounded-4 p-3 shadow-sm">
                                <div class="text-muted small">Mulai Dari</div>
                                <div class="fs-4 fw-bold text-primary mt-1">Rp {{ number_format($stats['starting_price'], 0, ',', '.') }}</div>
                                <div class="small text-muted">per bulan</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-white text-dark rounded-4 p-3 shadow-sm d-flex align-items-center gap-3">
                                <i class="bi bi-shield-check fs-2 text-primary"></i>
                                <div>
                                    <div class="fw-semibold">Fasilitas Bersama Lengkap</div>
                                    <div class="small text-muted">CCTV 24 Jam, Parkir Motor Luas, Dapur Bersama, Wi-Fi 100 Mbps</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-4">
        @if($publicAnnouncements->isNotEmpty())
            <div class="mb-4">
                @foreach($publicAnnouncements as $announcement)
                    <div class="alert alert-{{ $announcement->priority === 'darurat' ? 'danger' : ($announcement->priority === 'penting' ? 'warning' : 'info') }} shadow-sm border-0 rounded-3 d-flex align-items-start gap-3">
                        <i class="bi bi-megaphone-fill fs-4 mt-1"></i>
                        <div>
                            <div class="fw-bold">{{ $announcement->title }}</div>
                            <div class="small">{{ $announcement->content }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="row g-3 mb-4">
            @foreach($roomTypes as $type)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold mb-0">{{ $type->name }}</h5>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $type->available_rooms_count }} tersedia
                                </span>
                            </div>
                            <div class="text-primary fw-bold fs-5 mb-2">
                                Rp {{ number_format($type->base_price, 0, ',', '.') }} <small class="text-muted fw-normal fs-6">/bulan</small>
                            </div>
                            <p class="text-muted small mb-3">{{ $type->description }}</p>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach(($type->facilities ?? []) as $facility)
                                    <span class="badge bg-light text-dark border">{{ $facility }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="katalog-kamar" class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <form action="{{ route('public.home') }}#katalog-kamar" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="search" class="form-label small fw-semibold">Cari Kamar / Tipe</label>
                        <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Contoh: A-102 atau Deluxe">
                    </div>
                    <div class="col-md-3">
                        <label for="type" class="form-label small fw-semibold">Tipe Kamar</label>
                        <select name="type" id="type" class="form-select">
                            <option value="">Semua Tipe</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" @selected(request('type') == $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label small fw-semibold">Status Ketersediaan</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                            <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
                            <option value="perbaikan" @selected(request('status') === 'perbaikan')>Perbaikan</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                        <a href="{{ route('public.home') }}#katalog-kamar" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <h4 class="fw-bold mb-3">Daftar Kamar Kos</h4>
        <div class="row g-4">
            @forelse($rooms as $room)
                @php
                    $badgeClass = match($room->status) {
                        'tersedia' => 'bg-success',
                        'terisi' => 'bg-secondary',
                        default => 'bg-warning text-dark',
                    };
                    $statusLabel = match($room->status) {
                        'tersedia' => 'Tersedia',
                        'terisi' => 'Terisi',
                        default => 'Perbaikan',
                    };
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="position-relative bg-secondary bg-opacity-10" style="height: 190px;">
                            @if($room->photo)
                                <img src="{{ asset('storage/'.$room->photo) }}" alt="Kamar {{ $room->room_number }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-door-closed fs-1 mb-1"></i>
                                    <span class="small fw-semibold">Kamar {{ $room->room_number }}</span>
                                </div>
                            @endif
                            <span class="badge {{ $badgeClass }} position-absolute top-0 end-0 m-3 px-3 py-2">
                                {{ $statusLabel }}
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h5 class="fw-bold mb-0">Kamar {{ $room->room_number }}</h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $room->roomType->name }}</span>
                            </div>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-layers me-1"></i> Lantai {{ $room->floor }} &bull; <i class="bi bi-aspect-ratio ms-1 me-1"></i> {{ $room->size }}
                            </div>
                            <div class="fs-5 fw-bold text-primary mb-2">
                                {{ $room->formatted_price }} <small class="text-muted fw-normal fs-6">/bulan</small>
                            </div>
                            <p class="text-muted small flex-grow-1">{{ Str::limit($room->description ?: $room->roomType->description, 95) }}</p>
                            <div class="d-grid mt-2">
                                <a href="{{ route('public.rooms.show', $room) }}" class="btn {{ $room->status === 'tersedia' ? 'btn-primary' : 'btn-outline-secondary' }}">
                                    @if($room->status === 'tersedia')
                                        <i class="bi bi-calendar-plus me-1"></i> Detail &amp; Ajukan Booking
                                    @else
                                        <i class="bi bi-eye me-1"></i> Lihat Detail Kamar
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
                        <h5 class="fw-semibold">Tidak ada kamar yang sesuai filter</h5>
                        <p class="text-muted mb-0">Silakan ubah kata kunci pencarian atau reset filter.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
