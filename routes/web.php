<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\KonsultasiController;
use App\Http\Controllers\User\AnakController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. RUTE PROFILE (Untuk Semua User yang Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. RUTE KHUSUS USER (Wali/Guru)
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    
    // Dashboard User
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    
    // Route Konsultasi
    Route::resource('konsultasi', KonsultasiController::class)->except(['edit', 'update']);
    
    // Route tambahan untuk mendapatkan daftar gejala (AJAX)
    Route::get('/konsultasi/gejala/list', [KonsultasiController::class, 'getGejala'])->name('konsultasi.gejala.list');
    
    // Route Anak (CRUD lengkap)
    Route::resource('anak', AnakController::class);
});

// 4. RUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Gejala (Full Resource)
    Route::resource('gejala', GejalaController::class);
});

// 5. Auth Routes (Breeze) - PASTIKAN INI ADA
require __DIR__.'/auth.php';

// 6. Redirect ke home kalau akses root
Route::get('/home', function () {
    return redirect()->route('home');
});