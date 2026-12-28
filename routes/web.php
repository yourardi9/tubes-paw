<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Tenant\PortalController;
use Illuminate\Support\Facades\Route;

// Public Kos Catalog & Booking
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/kamar/{room}', [PublicController::class, 'showRoom'])->name('public.rooms.show');
Route::post('/booking', [PublicController::class, 'storeBooking'])->name('public.booking.store');
Route::get('/cek-booking', [PublicController::class, 'checkBooking'])->name('public.booking.check');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // Admin Dashboard & Management Ro  utes
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function (): void {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('room-types', RoomTypeController::class)->except(['show']);

        Route::get('rooms-data', [RoomController::class, 'getData'])->name('rooms.getData');
        Route::resource('rooms', RoomController::class);

        Route::get('tenants-data', [TenantController::class, 'getData'])->name('tenants.getData');
        Route::post('tenants/{tenant}/checkout', [TenantController::class, 'checkout'])->name('tenants.checkout');
        Route::get('tenants/{tenant}/download-ktp', [TenantController::class, 'downloadKtp'])->name('tenants.downloadKtp');
        Route::resource('tenants', TenantController::class);

        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::post('bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
        Route::post('bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
        Route::get('bookings/{booking}/download-ktp', [BookingController::class, 'downloadKtp'])->name('bookings.downloadKtp');

        Route::get('payments-data', [PaymentController::class, 'getData'])->name('payments.getData');
        Route::post('payments/generate-monthly', [PaymentController::class, 'generateMonthly'])->name('payments.generateMonthly');
        Route::get('payments/export-excel', [PaymentController::class, 'exportExcel'])->name('payments.exportExcel');
        Route::get('payments/export-pdf', [PaymentController::class, 'exportPdf'])->name('payments.exportPdf');
        Route::post('payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
        Route::post('payments/{payment}/upload-proof', [PaymentController::class, 'uploadProof'])->name('payments.uploadProof');
        Route::resource('payments', PaymentController::class)->except(['edit', 'update']);

        Route::get('complaints-data', [ComplaintController::class, 'getData'])->name('complaints.getData');
        Route::post('complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
        Route::resource('complaints', ComplaintController::class)->except(['edit', 'update']);

        Route::resource('announcements', AnnouncementController::class)->except(['show']);
    });

    // Tenant Portal Routes
    Route::prefix('penghuni')->name('tenant.')->middleware('role:penghuni')->group(function (): void {
        Route::get('dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('pembayaran', [PortalController::class, 'payments'])->name('payments');
        Route::post('pembayaran/{payment}/upload-proof', [PortalController::class, 'uploadProof'])->name('payments.uploadProof');
        Route::get('keluhan', [PortalController::class, 'complaints'])->name('complaints');
        Route::post('keluhan', [PortalController::class, 'storeComplaint'])->name('complaints.store');
    });
});
