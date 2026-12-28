@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">
                    Klik detail kamar untuk melihat riwayat penghuni aktif maupun yang sudah keluar.
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.room-types.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-tags me-1"></i> Tipe Kamar
                </a>

                <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Kamar
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0 bg-white w-100"
                    id="roomsTable">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>No.</th>
                            <th>No. Kamar</th>
                            <th>Tipe</th>
                            <th>Lantai</th>
                            <th>Harga/Bulan</th>
                            <th>Status</th>
                            <th>Penghuni Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
@endsection
