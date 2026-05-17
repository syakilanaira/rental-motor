<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenyewaController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Motor
Route::resource('motors', MotorController::class);

// CRUD Peminjaman
Route::resource('peminjaman', PeminjamanController::class);

Route::patch('/peminjaman/{peminjaman}/selesai', [PeminjamanController::class, 'selesai'])
    ->name('peminjaman.selesai');

// STORE PENYEWA
Route::post('/penyewa/store', [PenyewaController::class, 'store'])
    ->name('penyewa.store');
