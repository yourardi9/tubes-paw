<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/rooms/{room}', [PublicController::class, 'showRoom'])->name('public.rooms.show');
Route::post('/bookings', [PublicController::class, 'storeBooking'])->name('public.booking.store');
Route::get('/booking-status', [PublicController::class, 'checkBooking'])->name('public.booking.check');

// Login
Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate']);
});

Route::middleware('auth')->group(function (): void {
    // Logout dan profil
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // Pengumuman (khusus admin)
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
        if (class_exists(\App\Http\Controllers\Admin\DashboardController::class)) {
            Route::get('dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        } else {
            Route::redirect('dashboard', '/admin/bookings')->name('dashboard');
        }
        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::post('bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
        Route::post('bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
        Route::get('bookings/{booking}/ktp', [BookingController::class, 'downloadKtp'])->name('bookings.downloadKtp');
        Route::resource('tenants', TenantController::class);
        Route::post('tenants/{tenant}/checkout', [TenantController::class, 'checkout'])->name('tenants.checkout');
        Route::get('tenants/{tenant}/ktp', [TenantController::class, 'downloadKtp'])->name('tenants.downloadKtp');
    });
});
