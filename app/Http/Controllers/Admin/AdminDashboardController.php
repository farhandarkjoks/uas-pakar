<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\Anak;
use App\Models\User;
use App\Models\Konsultasi;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama
        $totalGejala = Gejala::count();
        $totalAnak = Anak::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalKonsultasi = Konsultasi::count();

        // Statistik Tambahan
        $userAktif = User::where('role', 'user')->whereNotNull('email_verified_at')->count();
        $gejalaAktif = Gejala::count(); // atau tambahkan kondisi is_active jika ada
        $konsultasiHariIni = Konsultasi::whereDate('created_at', today())->count();
        $anakBaru = Anak::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Distribusi Hasil Diagnosa
        $distribusiHasil = [
            'tinggi' => Konsultasi::where('hasil_bayes', '>=', 75)->count(),
            'sedang' => Konsultasi::whereBetween('hasil_bayes', [40, 74])->count(),
            'rendah' => Konsultasi::where('hasil_bayes', '<', 40)->count(),
        ];

        // 5 Riwayat Konsultasi Terakhir
        $konsultasiTerbaru = Konsultasi::with(['anak', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalGejala',
            'totalAnak',
            'totalUsers',
            'totalKonsultasi',
            'userAktif',
            'gejalaAktif',
            'konsultasiHariIni',
            'anakBaru',
            'distribusiHasil',
            'konsultasiTerbaru'
        ));
    }
}