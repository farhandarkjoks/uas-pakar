<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Mengambil riwayat terakhir dengan relasi 'anak'
        // Menggunakan 'first()' adalah pilihan yang tepat untuk satu data
        $riwayatTerakhir = Konsultasi::with('anak')
            ->whereHas('anak', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->latest()
            ->first();
        
        // Controller ini sudah siap mengirim data ke view 'user.dashboard'
        // Jika tidak ada data, $riwayatTerakhir akan bernilai null, 
        // yang sudah ditangani oleh @if($riwayatTerakhir) di file Blade Anda.
        return view('user.dashboard', compact('riwayatTerakhir'));
    }
}