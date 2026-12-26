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
                        <form action="{{ route('admin.room-types.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Nama Tipe Kamar *
                                </label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Deluxe AC" required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="base_price" class="form-label">
                                    Harga Dasar per Bulan (Rp) *
                                </label>
                                <input type="number" name="base_price" id="base_price"
                                    class="form-control @error('base_price') is-invalid @enderror"
                                    value="{{ old('base_price') }}"
                                    min="100000" required>

                                @error('base_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="facilities" class="form-label">
                                    Fasilitas (pisahkan dengan koma) *
                                </label>
                                <input type="text" name="facilities" id="facilities"
                                    class="form-control @error('facilities') is-invalid @enderror"
                                    value="{{ old('facilities') }}"
                                    placeholder="AC, Kamar Mandi Dalam, Kasur Queen, Wi-Fi"
                                    required>

                                @error('facilities')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea name="description" id="description"
                                    rows="3" class="form-control">{{ old('description') }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.room-types.index') }}"
                                    class="btn btn-outline-secondary">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
