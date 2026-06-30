<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\UserController; 
use App\Http\Controllers\Admin\RiwayatKonsultasiController; // Import baru untuk Riwayat Admin
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\KonsultasiController;
use App\Http\Controllers\User\AnakController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama & Redirect
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/home', function () {
    return redirect()->route('home');
});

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
    
    // NOTE: Route spesifik/custom AJAX wajib ditaruh DI ATAS Route::resource
    Route::get('/konsultasi/gejala/list', [KonsultasiController::class, 'getGejala'])->name('konsultasi.gejala.list');
    
    // Route Konsultasi
    Route::resource('konsultasi', KonsultasiController::class)->except(['edit', 'update']);
    
    // Route Anak (CRUD lengkap)
    Route::resource('anak', AnakController::class);
});

// 4. RUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Gejala (Full Resource)
    Route::resource('gejala', GejalaController::class);

    // CRUD Manajemen User
    Route::resource('users', UserController::class)->except(['create', 'show']);

    // Riwayat Konsultasi Admin (Ditambahkan di sini agar sinkron dengan menu navbar)
    Route::get('/riwayat', [RiwayatKonsultasiController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatKonsultasiController::class, 'show'])->name('riwayat.show');
    Route::delete('/riwayat/{id}', [RiwayatKonsultasiController::class, 'destroy'])->name('riwayat.destroy');
});

// 5. Auth Routes (Breeze)
require __DIR__.'/auth.php';