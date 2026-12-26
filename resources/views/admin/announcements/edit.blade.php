@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold">{{ $pageTitle }}</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Pengumuman *</label>
                                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $announcement->title) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Isi Pengumuman *</label>
                                <textarea name="content" id="content" rows="4" class="form-control" required>{{ old('content', $announcement->content) }}</textarea>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="priority" class="form-label">Prioritas *</label>
                                    <select name="priority" id="priority" class="form-select" required>
                                        <option value="info" @selected($announcement->priority === 'info')>Info</option>
                                        <option value="penting" @selected($announcement->priority === 'penting')>Penting</option>
                                        <option value="darurat" @selected($announcement->priority === 'darurat')>Darurat</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="expires_at" class="form-label">Berlaku Sampai (Opsional)</label>
                                    <input type="date" name="expires_at" id="expires_at" class="form-control" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1" @checked($announcement->is_active)>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                            <div class="form-check mb-4">
                                <input type="checkbox" class="form-check-input" name="is_public" id="is_public" value="1" @checked($announcement->is_public)>
                                <label class="form-check-label" for="is_public">Tampilkan di Halaman Publik</label>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
