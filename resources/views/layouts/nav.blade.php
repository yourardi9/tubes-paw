@php
    $currentRouteName = Route::currentRouteName() ?? '';
    $user = Auth::user();
@endphp

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
        <a href="{{ route('public.home') }}" class="navbar-brand fw-bold d-flex align-items-center">
            <i class="bi bi-houses-fill me-2"></i> Kos Singgahpai
        </a>

        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarKos">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarKos">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a href="{{ route('public.home') }}" class="nav-link {{ str_starts_with($currentRouteName, 'public.home') || str_starts_with($currentRouteName, 'public.rooms') ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-grid-1x2 me-1"></i> Katalog Kamar
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('public.booking.check') }}" class="nav-link {{ $currentRouteName === 'public.booking.check' ? 'active fw-semibold' : '' }}">
                        <i class="bi bi-search me-1"></i> Cek Booking
                    </a>
                </li>

                @if($user && $user->isAdmin())
                    @if(class_exists(\App\Http\Controllers\Admin\DashboardController::class) && Route::has('admin.dashboard'))
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ $currentRouteName === 'admin.dashboard' ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ str_starts_with($currentRouteName, 'admin.room') || str_starts_with($currentRouteName, 'admin.tenants') ? 'active fw-semibold' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-building me-1"></i> Kamar &amp; Penghuni
                        </a>
                        <ul class="dropdown-menu">
                            @if(Route::has('admin.room-types.index'))
                                <li><a class="dropdown-item" href="{{ route('admin.room-types.index') }}">Tipe Kamar</a></li>
                            @endif
                            @if(Route::has('admin.rooms.index'))
                                <li><a class="dropdown-item" href="{{ route('admin.rooms.index') }}">Data Kamar &amp; Riwayat</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('admin.tenants.index') }}">Data Penghuni</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ str_starts_with($currentRouteName, 'admin.bookings') ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-calendar-check me-1"></i> Booking
                        </a>
                    </li>
                    @if(Route::has('admin.payments.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.payments.index') }}" class="nav-link {{ str_starts_with($currentRouteName, 'admin.payments') ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-cash-coin me-1"></i> Pembayaran
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.complaints.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.complaints.index') }}" class="nav-link {{ str_starts_with($currentRouteName, 'admin.complaints') ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-tools me-1"></i> Keluhan
                        </a>
                    </li>
                    @endif
                    @if(Route::has('admin.announcements.index'))
                    <li class="nav-item">
                        <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ str_starts_with($currentRouteName, 'admin.announcements') ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-megaphone me-1"></i> Pengumuman
                        </a>
                    </li>
                    @endif
                @elseif($user && $user->isTenant())
                    @if(Route::has('tenant.dashboard'))
                    <li class="nav-item">
                        <a href="{{ route('tenant.dashboard') }}" class="nav-link {{ $currentRouteName === 'tenant.dashboard' ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-house-heart me-1"></i> Portal Penghuni
                        </a>
                    </li>
                    @endif
                    @if(Route::has('tenant.payments'))
                    <li class="nav-item">
                        <a href="{{ route('tenant.payments') }}" class="nav-link {{ $currentRouteName === 'tenant.payments' ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-receipt me-1"></i> Tagihan &amp; Bayar
                        </a>
                    </li>
                    @endif
                    @if(Route::has('tenant.complaints'))
                    <li class="nav-item">
                        <a href="{{ route('tenant.complaints') }}" class="nav-link {{ $currentRouteName === 'tenant.complaints' ? 'active fw-semibold' : '' }}">
                            <i class="bi bi-wrench-adjustable me-1"></i> Keluhan Kamar
                        </a>
                    </li>
                    @endif
                @endif
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('profile') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-person-circle me-1"></i> {{ $user->name }}
                        <span class="badge bg-light text-primary ms-1">{{ $user->isAdmin() ? 'Admin' : 'Penghuni' }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin / Penghuni
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
