@extends('layouts.app')
@section('content')
    <div class="container my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">Kelola tagihan sewa bulanan, verifikasi bukti transfer, dan ekspor laporan.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.payments.exportExcel') }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.payments.exportPdf') }}" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('admin.payments.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Buat Tagihan
                </a>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="text-muted small">Total Pemasukan Terverifikasi (Lunas)</div>
                        <div class="fs-4 fw-bold text-success">Rp {{ number_format($summary['total_paid'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="text-muted small">Menunggu Verifikasi Bukti Transfer</div>
                        <div class="fs-4 fw-bold text-warning">{{ $summary['pending_verification'] }} tagihan</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="text-muted small">Belum Dibayar</div>
                        <div class="fs-4 fw-bold text-danger">{{ $summary['unpaid'] }} tagihan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-bold">Generate Tagihan Bulanan Otomatis</div>
                    <div class="small text-muted">Buat tagihan otomatis untuk seluruh penghuni aktif pada bulan yang dipilih.</div>
                </div>
                <form action="{{ route('admin.payments.generateMonthly') }}" method="POST" class="d-flex gap-2 align-items-center">
                    @csrf
                    <input type="month" name="billing_month" class="form-control form-control-sm" value="{{ date('Y-m') }}" required>
                    <button type="submit" class="btn btn-dark btn-sm text-nowrap">
                        <i class="bi bi-lightning-charge me-1"></i> Generate Tagihan
                    </button>
                </form>
            </div>
        </div>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0 bg-white w-100" id="paymentsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>No.</th>
                            <th>Invoice</th>
                            <th>Penghuni</th>
                            <th>Kamar</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection
