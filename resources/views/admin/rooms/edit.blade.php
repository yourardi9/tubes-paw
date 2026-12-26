@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold">{{ $pageTitle }}</h5>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('admin.rooms.update', $room) }}"
                            method="POST" enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="room_number" class="form-label">Nomor Kamar *</label>
                                    <input type="text" name="room_number" id="room_number"
                                        class="form-control @error('room_number') is-invalid @enderror"
                                        value="{{ old('room_number', $room->room_number) }}" required>
                                    @error('room_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="room_type_id" class="form-label">Tipe Kamar *</label>
                                    <select name="room_type_id" id="room_type_id"
                                        class="form-select" required>
                                        @foreach($roomTypes as $type)
                                            <option value="{{ $type->id }}"
                                                @selected(old('room_type_id', $room->room_type_id) == $type->id)>
                                                {{ $type->name }} (Rp {{ number_format($type->base_price, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="floor" class="form-label">Lantai *</label>
                                    <input type="number" name="floor" id="floor"
                                        class="form-control"
                                        value="{{ old('floor', $room->floor) }}"
                                        min="1" max="20" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="size" class="form-label">Ukuran Kamar *</label>
                                    <input type="text" name="size" id="size"
                                        class="form-control"
                                        value="{{ old('size', $room->size) }}" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="price" class="form-label">
                                        Harga Sewa / Bulan (Rp) *
                                    </label>
                                    <input type="number" name="price" id="price"
                                        class="form-control"
                                        value="{{ old('price', $room->price) }}"
                                        min="100000" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status Kamar *</label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="tersedia"
                                            @selected(old('status', $room->status) === 'tersedia')>
                                            Tersedia
                                        </option>
                                        <option value="terisi"
                                            @selected(old('status', $room->status) === 'terisi')>
                                            Terisi
                                        </option>
                                        <option value="perbaikan"
                                            @selected(old('status', $room->status) === 'perbaikan')>
                                            Perbaikan
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="photo" class="form-label">Ganti Foto Kamar</label>
                                    <input type="file" name="photo" id="photo"
                                        class="form-control @error('photo') is-invalid @enderror"
                                        accept="image/*">

                                    @if($room->photo)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/'.$room->photo) }}"
                                                alt="Foto kamar"
                                                class="rounded" style="height: 60px;">
                                        </div>
                                    @endif

                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">
                                        Deskripsi Kamar
                                    </label>
                                    <textarea name="description" id="description"
                                        rows="3" class="form-control">{{ old('description', $room->description) }}</textarea>
                                </div>

                            </div>

                            <div class="mt-4 d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.rooms.index') }}"
                                    class="btn btn-outline-secondary">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
