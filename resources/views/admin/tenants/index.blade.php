
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Penghuni</h3>
            <p class="text-muted mb-0">Kelola data penghuni kos.</p>
        </div>
        <a href="{{ route('admin.tenants.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Penghuni
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Kamar</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenants as $tenant)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $tenant->name }}</td>
                                <td>{{ $tenant->room->room_number ?? '-' }}</td>
                                <td>{{ $tenant->email }}</td>
                                <td>{{ $tenant->phone }}</td>
                                <td>{{ $tenant->check_in_date?->format('d-m-Y') ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $tenant->status === 'aktif' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($tenant->status) }}
                                    </span>
                                </td>
                                <td>
                                    @include('admin.tenants.actions', ['tenant' => $tenant])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada data penghuni.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tenants->links() }}
        </div>
    </div>
</div>
@endsection
