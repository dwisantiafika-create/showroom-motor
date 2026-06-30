<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ShowroomController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SuperAdminController;

// =====================================================
// PUBLIC ROUTES
// =====================================================
Route::get('/', [ShowroomController::class, 'home'])->name('home');
Route::get('/catalog', [ShowroomController::class, 'catalog'])->name('catalog');
Route::get('/motorcycle/{id}', [ShowroomController::class, 'detail'])->name('detail');
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

// Midtrans callback - harus PUBLIC (dipanggil dari server Midtrans)
Route::post('/midtrans/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// =====================================================
// GUEST ROUTES (hanya untuk belum login)
// =====================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// =====================================================
// ADMIN ROUTES (hanya admin)
// =====================================================
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard utama
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kelola Data Motor (CRUD)
    Route::get('/motors', [MotorController::class, 'index'])->name('motors');
    Route::get('/motors/create', [MotorController::class, 'create'])->name('motors.create');
    Route::post('/motors', [MotorController::class, 'store'])->name('motors.store');
    Route::get('/motors/{id}/edit', [MotorController::class, 'edit'])->name('motors.edit');
    Route::put('/motors/{id}', [MotorController::class, 'update'])->name('motors.update');
    Route::delete('/motors/{id}', [MotorController::class, 'destroy'])->name('motors.destroy');

    // Kelola Booking / Pengajuan Pelanggan
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('bookings.status');

    // Kelola Transaksi
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/transactions/create', [AdminController::class, 'createTransaction'])->name('transactions.create');
    Route::post('/transactions', [AdminController::class, 'storeTransaction'])->name('transactions.store');
    Route::post('/transactions/{id}/status', [AdminController::class, 'updateTransactionStatus'])->name('transactions.status');

    // Laporan Penjualan
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');

    // Profil Admin
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
});

// =====================================================
// CUSTOMER ROUTES (harus login)
// =====================================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
    Route::get('/profile', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::post('/profile', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/profile/password', [CustomerController::class, 'updatePassword'])->name('customer.profile.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Payment Routes - hanya untuk user yang login
    Route::get('/payment/{invoice_number}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{invoice_number}/simulate-success', [PaymentController::class, 'simulateSuccess'])->name('payment.simulate');
});

// Legacy admin route (backward compat)
Route::post('/admin/inquiry/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.inquiry.status');

// =====================================================
// SUPER ADMIN ROUTES (hanya super_admin / pemilik)
// =====================================================
Route::middleware(['super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard Monitoring
    Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    // Kelola User & Admin
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/users/create', [SuperAdminController::class, 'createAdmin'])->name('users.create');
    Route::post('/users', [SuperAdminController::class, 'storeAdmin'])->name('users.store');
    Route::get('/users/{id}/edit', [SuperAdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [SuperAdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [SuperAdminController::class, 'deleteUser'])->name('users.delete');

    // Profil Super Admin
    Route::get('/profile', [SuperAdminController::class, 'profile'])->name('profile');
    Route::post('/profile', [SuperAdminController::class, 'updateProfile'])->name('profile.update');
});
