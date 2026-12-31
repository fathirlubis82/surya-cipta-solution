<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminCatalogController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSparepartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (D-01 .. D-04, D-08, D-09, D-20)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/mode-tamu', [PublicController::class, 'guestOverview'])->name('guest.overview');
Route::get('/profil-usaha', [PublicController::class, 'about'])->name('about');
Route::get('/katalog-tarif', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/garansi-antar-jemput', [PublicController::class, 'warranty'])->name('warranty');
Route::get('/lacak-servis', [PublicController::class, 'tracking'])->name('tracking')->middleware('auth');
Route::get('/lokasi-kontak', [PublicController::class, 'contact'])->name('contact');

// Alur Booking Servis (D-21 Gate, D-05 Form, D-06 Validation, D-07 Konfirmasi)
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::middleware('auth')->group(function () {
    Route::get('/booking/form', [BookingController::class, 'showForm'])->name('booking.form');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
});
Route::get('/booking/berhasil/{bookingCode}', [BookingController::class, 'success'])->name('booking.success');

// Autentikasi (D-10 Login, D-11 Error, Daftar, Demo Login, Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Portal Pelanggan (D-22)
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/portal', [CustomerPortalController::class, 'index'])->name('customer.portal');
    Route::post('/portal/profile', [CustomerPortalController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/portal/password', [CustomerPortalController::class, 'updatePassword'])->name('customer.password.update');
});

// Dashboard Admin Workshop (D-12 .. D-16 + M-17 .. M-19)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/booking', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/status/{booking?}', [AdminBookingController::class, 'editStatus'])->name('bookings.status');
    Route::post('/booking/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status.update');

    Route::get('/booking/kondisi/{booking?}', [AdminBookingController::class, 'editCondition'])->name('bookings.condition');
    Route::post('/booking/{booking}/kondisi', [AdminBookingController::class, 'updateCondition'])->name('bookings.condition.update');

    Route::get('/booking/pembayaran/{booking?}', [AdminBookingController::class, 'editPayment'])->name('bookings.payment');
    Route::post('/booking/{booking}/pembayaran', [AdminBookingController::class, 'updatePayment'])->name('bookings.payment.update');

    Route::get('/sparepart', [AdminSparepartController::class, 'index'])->name('spareparts.index');
    Route::post('/sparepart', [AdminSparepartController::class, 'store'])->name('spareparts.store');
    Route::post('/sparepart/{order}/status', [AdminSparepartController::class, 'updateStatus'])->name('spareparts.status');

    Route::get('/katalog', [AdminCatalogController::class, 'index'])->name('catalog.index');
    Route::post('/katalog', [AdminCatalogController::class, 'storeCategory'])->name('catalog.category.store');
    Route::post('/katalog/{category}', [AdminCatalogController::class, 'updateCategory'])->name('catalog.category.update');
    Route::post('/katalog/{category}/hapus', [AdminCatalogController::class, 'destroyCategory'])->name('catalog.category.destroy');
    Route::post('/katalog-garansi', [AdminCatalogController::class, 'updateWarranty'])->name('catalog.warranty.update');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/laporan/stok/{stock}', [AdminReportController::class, 'restock'])->name('reports.restock');

    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::post('/pelanggan/{user}', [AdminCustomerController::class, 'update'])->name('customers.update');
    Route::post('/pelanggan/{user}/reset-password', [AdminCustomerController::class, 'resetPassword'])->name('customers.reset-password');

    Route::get('/akun', [AdminAccountController::class, 'index'])->name('account.index');
    Route::post('/akun/profil', [AdminAccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/akun/avatar', [AdminAccountController::class, 'updateAvatar'])->name('account.avatar.update');
    Route::post('/akun/avatar/hapus', [AdminAccountController::class, 'deleteAvatar'])->name('account.avatar.delete');
    Route::post('/akun/password', [AdminAccountController::class, 'updatePassword'])->name('account.password.update');
});
