<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostinganController;
use Illuminate\Support\Facades\Route;

// Redirect root ke beranda atau login
Route::get('/', function () {
    return auth()->check() ? redirect('/beranda') : redirect('/login');
});

// ========================================
// Route Tamu (belum login)
// ========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'tampilRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'prosesRegister'])->name('register.proses');
});

// ========================================
// Route User Terautentikasi
// ========================================
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Beranda - semua user bisa akses
    Route::get('/beranda', [BerandaController::class, 'tampilBeranda'])->name('beranda');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'tampilDashboard'])->name('dashboard');

    // Postingan - semua user login bisa tambah, edit, hapus
    Route::get('/postingan/tambah', [PostinganController::class, 'tampilFormTambah'])->name('postingan.tambah');
    Route::post('/postingan/simpan', [PostinganController::class, 'simpanPostingan'])->name('postingan.simpan');
    Route::get('/postingan/{id}/edit', [PostinganController::class, 'tampilFormEdit'])->name('postingan.edit');
    Route::put('/postingan/{id}/update', [PostinganController::class, 'updatePostingan'])->name('postingan.update');
    Route::delete('/postingan/{id}/hapus', [PostinganController::class, 'hapusPostingan'])->name('postingan.hapus');
});