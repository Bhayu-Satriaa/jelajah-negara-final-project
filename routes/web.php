<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\NegaraController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('daftar', DaftarController::class);

    Route::get('/cari', [NegaraController::class, 'cari'])->name('negara.cari');
    Route::post('/negara', [NegaraController::class, 'simpan'])->name('negara.simpan');
    Route::resource('negara', NegaraController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);

    Route::resource('kunjungan', KunjunganController::class)->except('show');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/pengguna', [AdminController::class, 'pengguna'])
            ->name('admin.pengguna');
    });
});
