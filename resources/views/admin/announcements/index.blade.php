@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">Informasi kos yang tampil di Dashboard Admin dan Portal Penghuni.</small>
            </div>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Buat Pengumuman
            </a>
        </div>

        <div class="row g-3">
            @forelse($announcements as $item)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="badge {{ $item->priority === 'darurat' ? 'bg-danger' : ($item->priority === 'penting' ? 'bg-warning text-dark' : 'bg-info text-dark') }} text-uppercase me-1">
                                        {{ $item->priority }}
                                    </span>
                                    <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    @if($item->is_public)
                                        <span class="badge bg-primary-subtle text-primary">Tampil di Publik</span>
                                    @endif
                                    <h5 class="fw-bold mt-2 mb-1">{{ $item->title }}</h5>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.announcements.edit', $item) }}" class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                            <p class="text-muted mb-2">{{ $item->content }}</p>
                            <div class="small text-muted">
                                Oleh {{ $item->author->name ?? 'Admin' }} &bull;
                                Dipublikasikan {{ $item->published_at?->format('d M Y') }}
                                @if($item->expires_at)
                                    &bull; Berlaku s/d {{ $item->expires_at->format('d M Y') }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">Belum ada pengumuman.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
