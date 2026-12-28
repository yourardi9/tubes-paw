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
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold">{{ $pageTitle }}</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="tenant_id" class="form-label">Penghuni Aktif *</label>
                                <select name="tenant_id" id="tenant_id" class="form-select @error('tenant_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Penghuni --</option>
                                    @foreach($tenants as $tenant)
                                        <option value="{{ $tenant->id }}" data-price="{{ $tenant->room->price ?? 0 }}" @selected(old('tenant_id') == $tenant->id)>
                                            {{ $tenant->name }} (Kamar {{ $tenant->room->room_number ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('tenant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                     <label for="billing_month" class="form-label">Periode Bulan *</label>
                                    <input type="month" name="billing_month" id="billing_month" class="form-control" value="{{ old('billing_month', date('Y-m')) }}" required>
                                </div>
                                <div class="col-md-6">
                                     <label for="due_date" class="form-label">Jatuh Tempo *</label>
                                    <input type="date" name="due_date" id="due_date" class="form-control" value="{{ old('due_date', date('Y-m-10')) }}" required>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                     <label for="amount" class="form-label">Nominal (Rp) *</label>
                                    <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" min="50000" required>
                                </div>
                                <div class="col-md-6">
                                     <label for="status" class="form-label">Status Awal *</label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="belum_bayar" @selected(old('status') === 'belum_bayar')>Belum Bayar</option>
                                        <option value="lunas" @selected(old('status') === 'lunas')>Sudah Lunas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">

                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label">Metode Bayar (jika lunas)</label>
                                    <input type="text" name="payment_method" id="payment_method" class="form-control" value="{{ old('payment_method') }}" placeholder="Transfer BCA / QRIS / Tunai">
                                </div>
                                <div class="col-md-6">
                                    <label for="proof_image" class="form-label">Foto Bukti Transfer (Opsional)</label>
                                    <input type="file" name="proof_image" id="proof_image" class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="notes" class="form-label">Catatan</label>
                                <textarea name="notes" id="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.getElementById('tenant_id')?.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const price = selected?.dataset?.price;
            if (price) {
                document.getElementById('amount').value = price;
            }
        });
    </script>
@endpush
