@extends('layouts.app')

@section('content')
    <div class="container my-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">
                    {{ $room->roomType->name }} &bull;
                    Lantai {{ $room->floor }} &bull;
                    {{ $room->size }}
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.rooms.edit', $room) }}"
                    class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>

                <a href="{{ route('admin.rooms.index') }}"
                    class="btn btn-outline-secondary btn-sm">
                    Kembali
                </a>
            </div>
        </div>

        <div class="row g-4 mb-4">

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                    <div class="bg-secondary bg-opacity-10" style="height: 220px;">
                        @if($room->photo)
                            <img src="{{ asset('storage/'.$room->photo) }}"
                                alt="Kamar {{ $room->room_number }}"
                                class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                <i class="bi bi-door-open fs-1 mb-1"></i>
                                <span>Kamar {{ $room->room_number }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fs-4 fw-bold text-primary">
                                {{ $room->formatted_price }}/bln
                            </span>

                            <span class="badge {{ $room->status === 'tersedia' ? 'bg-success' : ($room->status === 'terisi' ? 'bg-primary' : 'bg-warning text-dark') }} fs-6">
                                {{ ucfirst($room->status) }}
                            </span>
                        </div>

                        <p class="text-muted small">
                            {{ $room->description ?: $room->roomType->description }}
                        </p>

                        <div class="d-flex flex-wrap gap-1">
                            @foreach(($room->roomType->facilities ?? []) as $facility)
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
                            <i class="bi bi-clock-history me-2 text-primary"></i>
                            Riwayat Penghuni Kamar (Aktif &amp; Sudah Keluar)
                        </h6>

                        <span class="badge bg-secondary">
                            {{ $room->tenants->count() }} riwayat
                        </span>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Nama Penghuni</th>
                                    <th>Tgl Masuk</th>
                                    <th>Tgl Keluar</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($room->tenants as $history)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $history->name }}</div>
                                            <div class="small text-muted">{{ $history->phone }}</div>
                                        </td>

                                        <td class="small">
                                            {{ $history->check_in_date->format('d M Y') }}
                                        </td>

                                        <td class="small">
                                            {{ $history->check_out_date ? $history->check_out_date->format('d M Y') : '-' }}
                                        </td>

                                        <td>
                                            @if($history->status === 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Keluar</span>
                                            @endif
                                        </td>

                                        <td class="small text-muted">
                                            {{ Str::limit($history->notes, 45) ?: '-' }}
                                        </td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.tenants.show', $history) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum pernah ditempati penghuni.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-4">

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Riwayat Pembayaran Kamar</h6>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-sm table-hover mb-0 align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Periode</th>
                                    <th>Penghuni</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($room->payments as $pay)
                                    <tr>
                                        <td class="small">
                                            {{ $pay->formatted_billing_month }}
                                        </td>

                                        <td class="small">
                                            {{ $pay->tenant->name ?? '-' }}
                                        </td>

                                        <td class="small">
                                            {{ $pay->formatted_amount }}
                                        </td>

                                        <td>
                                            <span class="badge {{ $pay->status === 'lunas' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ ucfirst(str_replace('_', ' ', $pay->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">
                                            Belum ada tagihan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Riwayat Keluhan &amp; Perbaikan</h6>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-sm table-hover mb-0 align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Tiket</th>
                                    <th>Judul</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($room->complaints as $comp)
                                    <tr>
                                        <td class="small">
                                            {{ $comp->ticket_number }}
                                        </td>

                                        <td class="small">
                                            {{ $comp->title }}
                                        </td>

                                        <td>
                                            <span class="badge {{ $comp->status === 'selesai' ? 'bg-success' : ($comp->status === 'diproses' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                                {{ ucfirst($comp->status) }}
                                            </span>
                                        </td>

                                        <td class="text-end">
                                            <a href="{{ route('admin.complaints.show', $comp) }}"
                                                class="btn btn-xs btn-outline-secondary py-0 px-2 small">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">
                                            Tidak ada keluhan tercatat.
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
@endsection
