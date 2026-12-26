@extends('layouts.app')
@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">{{ $pageTitle }}</h4>
                <small class="text-muted">
                    Unggah foto bukti transfer untuk tagihan yang belum dibayar atau ditolak.
                </small>
            </div>
            <a href="{{ route('tenant.dashboard') }}"
               class="btn btn-outline-secondary btn-sm">
                Kembali ke Portal
            </a>
        </div>

        <div class="row g-3">
            @forelse($payments as $pay)
                @php
                    $badge = match($pay->status) {
                        'lunas' => 'bg-success',
                        'menunggu_verifikasi' => 'bg-warning text-dark',
                        'ditolak' => 'bg-secondary',
                        default => 'bg-danger',
                    };
                @endphp

                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <span class="badge bg-light text-dark border me-1">
                                        {{ $pay->invoice_number }}
                                    </span>
                                    <span class="badge {{ $badge }}">
                                        {{ ucfirst(str_replace('_', ' ', $pay->status)) }}
                                    </span>
                                    <h5 class="fw-bold mt-2 mb-0">
                                        Sewa {{ $pay->formatted_billing_month }}
                                        &bull; Kamar {{ $pay->room->room_number ?? '-' }}
                                    </h5>
                                    <div class="small text-muted">
                                        Jatuh Tempo: {{ $pay->due_date?->format('d M Y') }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fs-4 fw-bold text-primary">
                                        {{ $pay->formatted_amount }}
                                    </div>
                                    @if($pay->payment_date)
                                        <div class="small text-muted">
                                            Dibayar: {{ $pay->payment_date->format('d M Y') }}
                                            ({{ $pay->payment_method }})
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if($pay->notes)
                                <div class="alert alert-light border small py-2 mb-3">
                                    <strong>Catatan:</strong> {{ $pay->notes }}
                                </div>
                            @endif

                            @if($pay->proof_image)
                                <div class="mb-3">
                                    <a href="{{ asset('storage/'.$pay->proof_image) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-image me-1"></i>
                                        Lihat Bukti Transfer Terunggah
                                    </a>
                                </div>
                            @endif

                            @if($pay->status !== 'lunas')
                                <form action="{{ route('tenant.payments.uploadProof', $pay) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="border-top pt-3">
                                    @csrf
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold">
                                                Metode Transfer *
                                            </label>
                                            <select name="payment_method"
                                                    class="form-select form-select-sm" required>
                                                <option value="Transfer BCA">Transfer BCA</option>
                                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                                                <option value="Transfer BRI">Transfer BRI</option>
                                                <option value="QRIS">QRIS</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold">
                                                Tanggal Transfer *
                                            </label>
                                            <input type="date" name="payment_date"
                                                   class="form-control form-control-sm"
                                                   value="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold">
                                                Foto Bukti Transfer *
                                            </label>
                                            <input type="file" name="proof_image"
                                                   class="form-control form-control-sm"
                                                   accept="image/*" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                                <i class="bi bi-upload me-1"></i> Kirim Bukti
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5 rounded-4">
                        Belum ada data tagihan sewa.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
