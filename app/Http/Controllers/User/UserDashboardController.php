<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Anak;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Total konsultasi
        $totalKonsultasi = Konsultasi::whereHas('anak', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        // Total anak
        $totalAnak = Anak::where('user_id', $userId)->count();

        // Riwayat terakhir
        $riwayatTerakhir = Konsultasi::with('anak')
            ->whereHas('anak', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->first();

        return view('user.dashboard', compact(
            'totalKonsultasi',
            'totalAnak',
            'riwayatTerakhir'
        ));
    }
}