@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">
                {{ $complaint->ticket_number }} - {{ $complaint->title }}
            </h4>
            <small class="text-muted">
                Kamar {{ $complaint->room->room_number ?? '-' }}
                &bull; Kategori: {{ $complaint->category }}
            </small>
        </div>

        <a href="{{ route('admin.complaints.index') }}"
           class="btn btn-outline-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Detail Laporan</h6>

                    @php
                        $badgeClass = match($complaint->status) {
                            'selesai' => 'bg-success',
                            'diproses' => 'bg-warning text-dark',
                            default => 'bg-danger',
                        };
                    @endphp

                    <span class="badge {{ $badgeClass }} fs-6">
                        {{ ucfirst($complaint->status) }}
                    </span>
                </div>

                <div class="card-body">
                    <dl class="row small mb-3">
                        <dt class="col-4 text-muted">Pelapor</dt>
                        <dd class="col-8">
                            {{ $complaint->tenant->name ?? $complaint->reporter->name ?? '-' }}
                        </dd>

                        <dt class="col-4 text-muted">Tanggal Lapor</dt>
                        <dd class="col-8">
                            {{ $complaint->created_at?->format('d M Y H:i') }}
                        </dd>

                        <dt class="col-4 text-muted">Selesai Pada</dt>
                        <dd class="col-8">
                            {{ $complaint->resolved_at?->format('d M Y H:i') ?: '-' }}
                        </dd>
                    </dl>

                    <h6 class="fw-bold small">Deskripsi Kerusakan</h6>
                    <p class="text-muted">{{ $complaint->description }}</p>

                    @if($complaint->photo)
                        <h6 class="fw-bold small mt-3">Foto Lampiran</h6>
                        <img src="{{ asset('storage/'.$complaint->photo) }}"
                             alt="Foto Keluhan"
                             class="img-fluid rounded-3 border"
                             style="max-height: 280px;">
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold">Perbarui Status Perbaikan</h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.complaints.updateStatus', $complaint) }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select name="status" id="status"
                                    class="form-select" required>
                                <option value="diajukan"
                                    @selected($complaint->status === 'diajukan')>
                                    Diajukan
                                </option>
                                <option value="diproses"
                                    @selected($complaint->status === 'diproses')>
                                    Diproses
                                </option>
                                <option value="selesai"
                                    @selected($complaint->status === 'selesai')>
                                    Selesai
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="admin_response" class="form-label">
                                Tanggapan / Catatan Perbaikan
                            </label>
                            <textarea name="admin_response"
                                      id="admin_response" rows="4"
                                      class="form-control"
                                      placeholder="Contoh: Teknisi sedang menuju lokasi / perbaikan selesai.">{{ old('admin_response', $complaint->admin_response) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
