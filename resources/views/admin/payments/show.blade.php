@extends('layouts.app')
@section('content')
    <div class="container my-4">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">{{ $payment->invoice_number }}</h4>
                <small class="text-muted">Periode {{ $payment->formatted_billing_month }} &bull; Kamar {{ $payment->room->room_number ?? '-' }}</small>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Rincian Tagihan</h6>
                        @php
                            $badgeClass = match($payment->status) {
                                'lunas' => 'bg-success',
                                'menunggu_verifikasi' => 'bg-warning text-dark',
                                'ditolak' => 'bg-secondary',
                                default => 'bg-danger',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} fs-6">{{ ucfirst(str_replace('_', ' ', $payment->status)) }}</span>
                    </div>
                    <div class="card-body">
                        <dl class="row small mb-4">
                            <dt class="col-5 text-muted">Penghuni</dt>
                            <dd class="col-7 fw-semibold">{{ $payment->tenant->name ?? '-' }}</dd>
                            <dt class="col-5 text-muted">Kamar</dt>
                            <dd class="col-7">{{ $payment->room->room_number ?? '-' }} ({{ $payment->room->roomType->name?? '-' }})</dd>
                            <dt class="col-5 text-muted">Nominal Tagihan</dt>
                            <dd class="col-7 fw-bold text-primary fs-5">{{ $payment->formatted_amount }}</dd>
                            <dt class="col-5 text-muted">Jatuh Tempo</dt>
                            <dd class="col-7">{{ $payment->due_date?->format('d M Y') }}</dd>
                            <dt class="col-5 text-muted">Tanggal Bayar</dt>
                            <dd class="col-7">{{ $payment->payment_date?->format('d M Y') ?: '-' }}</dd>
                            <dt class="col-5 text-muted">Metode Bayar</dt>
                            <dd class="col-7">{{ $payment->payment_method ?: '-' }}</dd>
                            <dt class="col-5 text-muted">Catatan</dt>
                            <dd class="col-7">{{ $payment->notes ?: '-' }}</dd>

                            @if($payment->verifier)
                                <dt class="col-5 text-muted">Diverifikasi Oleh</dt>
                                <dd class="col-7">{{ $payment->verifier->name }} ({{ $payment->verified_at?->format('d M Y H:i') }})</dd>
                            @endif
                        </dl>
                        @if($payment->status !== 'lunas')
                            <hr>
                            <h6 class="fw-bold mb-2">Verifikasi Pembayaran</h6>
                            <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-2">
                                    <label for="payment_method" class="form-label small">Metode Pembayaran</label>
                                    <input type="text" name="payment_method" id="payment_method" class="form-control form-control-sm" value="{{ $payment->payment_method ?: 'Transfer Bank' }}">
                                </div>
                                <div class="mb-2">
                                    <label for="verify_notes" class="form-label small">Catatan Verifikasi</label>
                                    <input type="text" name="notes" id="verify_notes" class="form-control form-control-sm" placeholder="Contoh: Mutasi BCA sesuai nominal">
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" name="action" value="approve" class="btn btn-success btn-sm flex-grow-1">
                                        <i class="bi bi-check-circle me-1"></i> Setujui &amp; Tandai Lunas
                                    </button>
                                    <button type="submit" name="action" value="reject" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-x-circle me-1"></i> Tolak Bukti
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-image me-2 text-primary"></i>Foto Bukti Transfer</h6>
                    </div>
                    <div class="card-body">
                        @if($payment->proof_image)
                            <div class="text-center mb-3">
                                <a href="{{ asset('storage/'.$payment->proof_image) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$payment->proof_image) }}" alt="Bukti Transfer" class="img-fluid rounded-3 border shadow-sm" style="max-height: 360px;">
                                </a>
                                <div class="small text-muted mt-2">Klik gambar untuk membuka ukuran penuh.</div>
                            </div>
                        @else
                            <div class="alert alert-light border text-center py-4 mb-3">
                                <i class="bi bi-receipt fs-1 text-muted d-block mb-2"></i>
                                Belum ada foto bukti transfer yang diunggah.
                            </div>
                        @endif
                        @if($payment->status !== 'lunas')
                            <hr>
                            <h6 class="fw-bold small mb-2">Atau Upload Bukti &amp; Tandai Lunas oleh Admin</h6>
                            <form action="{{ route('admin.payments.uploadProof', $payment) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-2 mb-2">
                                    <div class="col-sm-6">
                                        <input type="text" name="payment_method" class="form-control form-control-sm" placeholder="Metode (Transfer BCA/Tunai)" value="Transfer BCA" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <input type="file" name="proof_image" class="form-control form-control-sm" accept="image/*" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-upload me-1"></i> Upload Bukti &amp; Lunas
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
