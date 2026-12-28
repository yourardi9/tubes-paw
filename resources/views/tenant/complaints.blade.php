@extends('layouts.app')
@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">
                    Laporkan kerusakan fasilitas kamar dan pantau progres perbaikannya.
                </small>
            </div>
            <a href="{{ route('tenant.dashboard') }}"
               class="btn btn-outline-secondary btn-sm">
                Kembali ke Portal
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-plus-circle me-2 text-primary"></i>
                            Ajukan Keluhan / Perbaikan
                        </h6>
                    </div>

                    <div class="card-body">
                        @if($tenant && $tenant->room)
                            <form action="{{ route('tenant.complaints.store') }}"
                                  method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Kamar</label>
                                    <input type="text" class="form-control"
                                           value="Kamar {{ $tenant->room->room_number }}" disabled>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label small fw-semibold">Kategori *</label>
                                    <select name="category" id="category" class="form-select" required>
                                        <option value="AC & Elektronik">AC &amp; Elektronik</option>
                                        <option value="Air & Pipa">Air &amp; Pipa</option>
                                        <option value="Listrik">Listrik &amp; Lampu</option>
                                        <option value="Bangunan & Furnitur">Bangunan &amp; Furnitur</option>
                                        <option value="Kebersihan">Kebersihan</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label small fw-semibold">Judul Keluhan *</label>
                                    <input type="text" name="title" id="title"
                                           class="form-control @error('title') is-invalid @enderror"
                                           placeholder="Contoh: Keran air menetes" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label small fw-semibold">Detail Masalah *</label>
                                    <textarea name="description" id="description" rows="3"
                                              class="form-control @error('description') is-invalid @enderror"
                                              required></textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="photo" class="form-label small fw-semibold">
                                        Foto Kondisi (Opsional)
                                    </label>
                                    <input type="file" name="photo" id="photo"
                                           class="form-control" accept="image/*">
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-send me-1"></i> Kirim Keluhan
                                </button>
                            </form>
                        @else
                            <div class="alert alert-warning mb-0">
                                Anda belum terhubung dengan kamar aktif.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Daftar Keluhan Saya</h6>
                    </div>

                    <div class="card-body">
                        @forelse($complaints as $comp)
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <span class="badge bg-light text-dark border">
                                            {{ $comp->ticket_number }}
                                        </span>
                                        <span class="badge bg-secondary-subtle text-dark">
                                            {{ $comp->category }}
                                        </span>
                                        <h6 class="fw-bold mt-2 mb-0">{{ $comp->title }}</h6>
                                    </div>

                                    <span class="badge {{ $comp->status === 'selesai' ? 'bg-success' : ($comp->status === 'diproses' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucfirst($comp->status) }}
                                    </span>
                                </div>

                                <p class="small text-muted mb-2">{{ $comp->description }}</p>

                                @if($comp->photo)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/'.$comp->photo) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-secondary py-0">
                                            <i class="bi bi-image me-1"></i> Lihat Foto
                                        </a>
                                    </div>
                                @endif

                                @if($comp->admin_response)
                                    <div class="alert alert-info py-2 px-3 small mb-0">
                                        <strong>Tanggapan Pengelola:</strong>
                                        {{ $comp->admin_response }}
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">
                                Belum ada keluhan yang diajukan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
