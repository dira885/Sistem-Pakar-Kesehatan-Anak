<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PakarController;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pakar' => redirect()->route('pakar.dashboard'),
            default => redirect()->route('konsultasi.index'),
        };
    }
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 1. PERAN PENGGUNA UMUM (ORANG TUA / WALI ANAK)
Route::middleware(['auth', 'role:user,admin,pakar'])->group(function () {
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::post('/konsultasi', [KonsultasiController::class, 'proses'])->name('konsultasi.proses');
    Route::get('/konsultasi/hasil/{id}', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');
    Route::get('/riwayat', [KonsultasiController::class, 'riwayat'])->name('konsultasi.riwayat');
});

// 2. PERAN ADMINISTRATOR SISTEM
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::post('/gejala', [AdminController::class, 'storeGejala'])->name('gejala.store');
    Route::delete('/gejala/{id}', [AdminController::class, 'destroyGejala'])->name('gejala.destroy');

    Route::post('/penyakit', [AdminController::class, 'storePenyakit'])->name('penyakit.store');
    Route::delete('/penyakit/{id}', [AdminController::class, 'destroyPenyakit'])->name('penyakit.destroy');

    Route::post('/aturan', [AdminController::class, 'storeAturan'])->name('aturan.store');
    Route::delete('/aturan/{id}', [AdminController::class, 'destroyAturan'])->name('aturan.destroy');

    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
});

// 3. PERAN PAKAR / VALIDATOR DOMAIN (DOKTER ANAK)
Route::middleware(['auth', 'role:pakar'])->prefix('pakar')->name('pakar.')->group(function () {
    Route::get('/dashboard', [PakarController::class, 'dashboard'])->name('dashboard');
    Route::get('/validasi', [PakarController::class, 'dashboard'])->name('validasi.index');
    Route::post('/validasi/gejala/{id}', [PakarController::class, 'validasiGejala'])->name('validasi.gejala');
    Route::post('/validasi/aturan/{id}', [PakarController::class, 'validasiAturan'])->name('validasi.aturan');
});