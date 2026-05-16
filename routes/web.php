<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArsipBerkasController;
use App\Http\Controllers\BukuTamuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Routes
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.show');

    // Buku Tamu Routes
    Route::resource('buku-tamu', BukuTamuController::class);

    // Arsip Berkas Routes
    Route::post('buku-tamu/{bukuTamuId}/berkas', [ArsipBerkasController::class, 'upload'])->name('berkas.upload');
    Route::delete('berkas/{id}', [ArsipBerkasController::class, 'destroy'])->name('berkas.destroy');
    Route::get('berkas/{id}/download', [ArsipBerkasController::class, 'download'])->name('berkas.download');

    // Status Routes
    Route::put('buku-tamu/{bukuTamuId}/status', [StatusController::class, 'update'])->name('status.update');

    // User Management Routes (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
