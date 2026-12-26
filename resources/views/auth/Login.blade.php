@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-houses-fill fs-2"></i>
                            </div>
                            <h4 class="fw-bold mb-1">Login Kos Singgahpai</h4>
                            <p class="text-muted small mb-0">Masuk sebagai Pengelola Kos (Admin) atau Penghuni</p>
                        </div>

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" id="password" placeholder="Masukkan password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">
                        <div class="bg-light rounded-3 p-3 small text-muted">
                            <div class="fw-semibold text-dark mb-1"> Akun:</div>
                            <div><strong>Admin:</strong> <code>admin@kos</code> / <code>admin123</code></div>
                            <div><strong>Penghuni:</strong> <code>budi@kos.test</code> / <code>penghuni123</code></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
