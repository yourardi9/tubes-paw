@extends('layouts.app')
@section('content')
    <div class="container my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">
                    Pantau dan tindak lanjuti kerusakan fasilitas (AC, lampu, keran, dll.).
                </small>
            </div>
            <a href="{{ route('admin.complaints.create') }}"
               class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Catat Keluhan / Perbaikan
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="text-muted small">Status: Diajukan</div>
                        <div class="fs-4 fw-bold text-danger">
                            {{ $counts['diajukan'] }} tiket
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="text-muted small">Status: Diproses</div>
                        <div class="fs-4 fw-bold text-warning">
                            {{ $counts['diproses'] }} tiket
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="text-muted small">Status: Selesai</div>
                        <div class="fs-4 fw-bold text-success">
                            {{ $counts['selesai'] }} tiket
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0 bg-white w-100"
                       id="complaintsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>No.</th>
                            <th>Tiket</th>
                            <th>Kamar</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Masalah</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
