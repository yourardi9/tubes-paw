
@extends('layouts.app')

@section('content')
<section class="bg-primary text-white py-5">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary mb-3 px-3 py-2">
                    Lokasi Strategis Dekat Kampus & Pusat Kota
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Temukan Kamar Kos Nyaman di Kos Harmoni
                </h1>
                <p class="lead mb-4">
                    Hunian bersih, aman, Wi-Fi kencang, dan sistem
                    pembayaran serta keluhan kamar serba online.
                </p>
                <a href="#katalog-kamar" class="btn btn-light btn-lg">
                    Lihat Kamar Tersedia
                </a>
                <a href="{{ route('public.booking.check') }}"
                   class="btn btn-outline-light btn-lg">
                    Cek Status Booking
                </a>
            </div>

            <div class="col-lg-5">
                <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                    <div class="text-muted">Kamar Tersedia</div>
                    <div class="fs-2 fw-bold text-success">
                        {{ $stats['available_rooms'] }}
                    </div>
                    <div class="small text-muted">
                        dari {{ $stats['total_rooms'] }} total kamar
                    </div>
                    <hr>
                    <div class="text-muted">Mulai dari</div>
                    <div class="fs-4 fw-bold text-primary">
                        Rp {{ number_format($stats['starting_price'], 0, ',', '.') }}
                    </div>
                    <small class="text-muted">per bulan</small>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-4">
    @foreach($publicAnnouncements as $announcement)
        <div class="alert alert-info">
            <strong>{{ $announcement->title }}</strong>
            <div>{{ $announcement->content }}</div>
        </div>
    @endforeach

    <div class="row g-3 mb-4">
        @foreach($roomTypes as $type)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold">{{ $type->type }}</h5>
                        
                        <p class="text-muted small">{{ $type->rooms_count }} kamar</p>
                        <span class="badge bg-success">
                            {{ $type->available_rooms_count }} tersedia
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div id="katalog-kamar" class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('public.home') }}#katalog-kamar"
                  method="GET" class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Cari Kamar / Tipe</label>
                    <input type="text" name="search" class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Contoh: A-102">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tipe Kamar</label>
                    <select name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->type }}"
                                @selected(request('type') == $type->type)>
                                {{ $type->type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                        <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
                        <option value="perawatan" @selected(request('status') === 'perawatan')>Perawatan</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <h4 class="fw-bold mb-3">Daftar Kamar Kos</h4>

    <div class="row g-4">
        @forelse($rooms as $room)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    

                    <div class="card-body">
                        <h5 class="fw-bold">
                            Kamar {{ $room->room_number }}
                        </h5>

                        <div class="text-muted small">
                            {{ $room->type }}
                        </div>

                        <div class="text-primary fw-bold fs-5 mt-2">
                            {{ $room->formatted_price }}/bulan
                        </div>

                        <p class="text-muted small">
                            {{ $room->description ?: '-' }}
                        </p>

                        <span class="badge
                            {{ $room->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($room->status) }}
                        </span>

                        <a href="{{ route('public.rooms.show', $room) }}"
                           class="btn btn-primary w-100 mt-3">
                            Lihat Detail Kamar
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">
                    Tidak ada kamar yang sesuai dengan pencarian.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
