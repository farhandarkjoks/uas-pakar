<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        // Total anak yang didaftarkan oleh user
        $totalAnak = Anak::where('user_id', Auth::id())->count();
        
        // Total konsultasi yang dilakukan user
        $totalKonsultasi = Konsultasi::where('user_id', Auth::id())->count();
        
        // Distribusi hasil konsultasi
        $distribusiHasil = [
            'tinggi' => Konsultasi::where('user_id', Auth::id())
                ->where('hasil_bayes', '>=', 75)
                ->count(),
            'sedang' => Konsultasi::where('user_id', Auth::id())
                ->whereBetween('hasil_bayes', [40, 74])
                ->count(),
            'rendah' => Konsultasi::where('user_id', Auth::id())
                ->where('hasil_bayes', '<', 40)
                ->count(),
        ];
        
        // 5 Riwayat konsultasi terakhir
        $riwayatTerakhir = Konsultasi::with('anak')
            ->where('user_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();
        
        // Statistik tambahan
        $konsultasiBulanIni = Konsultasi::where('user_id', Auth::id())
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        $konsultasiTerakhir = Konsultasi::where('user_id', Auth::id())
            ->latest()
            ->first();
        
        // Anak dengan risiko tinggi
        $anakRisikoTinggi = Anak::where('user_id', Auth::id())
            ->whereHas('konsultasis', function ($query) {
                $query->where('hasil_bayes', '>=', 75);
            })
            ->count();
        
        return view('user.dashboard', compact(
            'totalAnak',
            'totalKonsultasi',
            'distribusiHasil',
            'riwayatTerakhir',
            'konsultasiBulanIni',
            'konsultasiTerakhir',
            'anakRisikoTinggi'
        ));
    }
}