<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Kos Singgahpai' }}</title>
    @vite('resources/sass/app.scss')
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    @include('layouts.nav')

    <main class="flex-grow-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="container mt-3">
                @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                @if(session('error')) <div class="alert alert-warning">{{ session('error') }}</div> @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small gap-2">
            <span><strong>Kos Singgahpai</strong> &dash; Sistem Informasi </span>
            <span>Jl. Siwalankerto No. 24, Surabaya &middot; WA: 0812-3456-7890</span>
        </div>
    </footer>

    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>
