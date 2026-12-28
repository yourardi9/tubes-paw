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
                    <form action="{{ route('admin.complaints.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="room_id" class="form-label">
                                    Kamar *
                                </label>

                                <select name="room_id" id="room_id"
                                        class="form-select" required>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}">
                                            {{ $room->room_number }}
                                            {{ $room->activeTenant
                                                ? '('.$room->activeTenant->name.')'
                                                : '(Kosong)' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">
                                    Kategori *
                                </label>

                                <select name="category" id="category"
                                        class="form-select" required>
                                    <option value="AC & Elektronik">AC & Elektronik</option>
                                    <option value="Air & Pipa">Air & Pipa</option>
                                    <option value="Listrik">Listrik & Lampu</option>
                                    <option value="Bangunan & Furnitur">Bangunan & Furnitur</option>
                                    <option value="Kebersihan">Kebersihan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Judul Masalah *
                            </label>
                            <input type="text" name="title" id="title"
                                   class="form-control"
                                   placeholder="Contoh: Keran kamar mandi bocor"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Deskripsi Kerusakan *
                            </label>
                            <textarea name="description" id="description"
                                      rows="3" class="form-control"
                                      required></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    Status Awal *
                                </label>
                                <select name="status" id="status"
                                        class="form-select" required>
                                    <option value="diajukan">Diajukan</option>
                                    <option value="diproses">Diproses</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="photo" class="form-label">
                                    Foto Kerusakan (Opsional)
                                </label>
                                <input type="file" name="photo" id="photo"
                                       class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="admin_response" class="form-label">
                                Tanggapan / Tindakan
                            </label>
                            <textarea name="admin_response" id="admin_response"
                                      rows="2" class="form-control"></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.complaints.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Simpan Keluhan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
