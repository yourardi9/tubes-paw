@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
            <a href="{{ route('admin.room-types.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Tipe Kamar
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Tipe</th>
                            <th>Harga Dasar / Bulan</th>
                            <th>Fasilitas</th>
                            <th>Jumlah Kamar</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($roomTypes as $index => $type)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $type->name }}
                                </td>

                                <td>
                                    Rp {{ number_format($type->base_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    @foreach(($type->facilities ?? []) as $facility)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $facility }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $type->rooms_count }} kamar
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.room-types.edit', $type) }}"
                                            class="btn btn-sm btn-outline-dark">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.room-types.destroy', $type) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus tipe kamar ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada tipe kamar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
