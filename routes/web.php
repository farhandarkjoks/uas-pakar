<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GejalaController;
use App\Http\Controllers\Admin\UserController; 
use App\Http\Controllers\Admin\RiwayatKonsultasiController;
use App\Http\Controllers\Admin\PenyakitController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\Admin\LaporanController; // <-- TAMBAHKAN INI
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\KonsultasiController;
use App\Http\Controllers\User\AnakController;
use App\Http\Controllers\User\RiwayatController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

// FIX: Gateway login untuk mengarahkan dashboard sesuai role
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->name('dashboard');

// 2. RUTE PROFILE
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. RUTE KHUSUS USER
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/konsultasi/gejala/list', [KonsultasiController::class, 'getGejala'])->name('konsultasi.gejala.list');
    
    Route::get('/konsultasi', [KonsultasiController::class, 'index'])->name('konsultasi.index');
    Route::post('/konsultasi', [KonsultasiController::class, 'store'])->name('konsultasi.store');
    
    Route::get('/konsultasi/hasil/{id}', [KonsultasiController::class, 'hasil'])->name('konsultasi.hasil');
    Route::get('/konsultasi/detail-perhitungan/{id}', [KonsultasiController::class, 'detailPerhitungan'])->name('konsultasi.detail_perhitungan');
    Route::get('/konsultasi/download-pdf/{id}', [KonsultasiController::class, 'downloadPdf'])->name('konsultasi.pdf');
    
    Route::get('/konsultasi/{id}', [KonsultasiController::class, 'show'])->name('konsultasi.show');
    Route::delete('/konsultasi/{id}', [KonsultasiController::class, 'destroy'])->name('konsultasi.destroy');
    
    Route::resource('anak', AnakController::class);

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatController::class, 'show'])->name('riwayat.show');
    Route::get('/riwayat/{id}/pdf', [RiwayatController::class, 'downloadPDF'])->name('riwayat.pdf');

    Route::get('/tentang-pakar', function () {
        return view('user.tentang-pakar');
    })->name('tentang-pakar');
});

// 4. RUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('gejala', GejalaController::class);
    Route::resource('penyakit', PenyakitController::class);
    Route::resource('rules', RuleController::class);
    Route::resource('users', UserController::class)->except(['create', 'show']);

    Route::get('/riwayat', [RiwayatKonsultasiController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{id}', [RiwayatKonsultasiController::class, 'show'])->name('riwayat.show');
    Route::delete('/riwayat/{id}', [RiwayatKonsultasiController::class, 'destroy'])->name('riwayat.destroy');

    // ===== ROUTE LAPORAN =====
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'downloadPDF'])->name('laporan.pdf');

    Route::prefix('data')->name('data.')->group(function () {
        Route::resource('dokter', DokterController::class);
        Route::resource('pasien', PasienController::class);
    });
});

// 5. Auth Routes (Breeze)
require __DIR__.'/auth.php';