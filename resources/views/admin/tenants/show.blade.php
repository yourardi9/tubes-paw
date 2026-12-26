
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Penghuni</h3>
        <a href="{{ route('admin.tenants.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            Informasi Penghuni
        </div>
        <div class="card-body">
            <table class="table">
                <tr><th width="220">Nama</th><td>{{ $tenant->name }}</td></tr>
                <tr><th>Email</th><td>{{ $tenant->email }}</td></tr>
                <tr><th>Telepon</th><td>{{ $tenant->phone }}</td></tr>
                <tr><th>Nomor KTP</th><td>{{ $tenant->id_card_number ?? '-' }}</td></tr>
                <tr><th>Kamar</th><td>{{ $tenant->room->room_number ?? '-' }}</td></tr>
                <tr><th>Tipe Kamar</th><td>{{ $tenant->room->type ?? '-' }}</td></tr>
                <tr><th>Alamat Asal</th><td>{{ $tenant->origin_address ?? '-' }}</td></tr>
                <tr><th>Kontak Darurat</th><td>{{ $tenant->emergency_contact ?? '-' }}</td></tr>
                <tr><th>Tanggal Masuk</th><td>{{ $tenant->check_in_date?->format('d-m-Y') ?? '-' }}</td></tr>
                <tr><th>Tanggal Keluar</th><td>{{ $tenant->check_out_date?->format('d-m-Y') ?? '-' }}</td></tr>
                <tr><th>Status</th><td>{{ ucfirst($tenant->status) }}</td></tr>
                <tr><th>Catatan</th><td>{{ $tenant->notes ?? '-' }}</td></tr>
            </table>

            @if($tenant->ktp_encrypted_filename)
                <a href="{{ route('admin.tenants.downloadKtp', $tenant) }}"
                   class="btn btn-outline-primary">
                    Download KTP
                </a>
            @endif

            <a href="{{ route('admin.tenants.edit', $tenant) }}"
               class="btn btn-warning">Edit Penghuni</a>
        </div>
    </div>
</div>
@endsection
