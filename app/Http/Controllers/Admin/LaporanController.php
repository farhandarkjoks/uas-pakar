<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Anak;
use App\Models\User;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        // Statistik
        $totalUser = User::count();
        $totalAnak = Anak::count();
        $totalKonsultasi = Konsultasi::count();

        // Distribusi hasil diagnosa
        $konsultasi = Konsultasi::with('penyakit')->get();
        $distribusi = [
            'rendah' => 0,
            'sedang' => 0,
            'tinggi' => 0,
            'lainnya' => 0
        ];

        foreach ($konsultasi as $k) {
            $nama = $k->penyakit->nama_penyakit ?? $k->kesimpulan ?? '';
            if (str_contains($nama, 'Ringan') || str_contains($k->kesimpulan ?? '', 'Rendah')) {
                $distribusi['rendah']++;
            } elseif (str_contains($nama, 'Sedang') || str_contains($k->kesimpulan ?? '', 'Sedang')) {
                $distribusi['sedang']++;
            } elseif (str_contains($nama, 'Berat') || str_contains($k->kesimpulan ?? '', 'Tinggi')) {
                $distribusi['tinggi']++;
            } else {
                $distribusi['lainnya']++;
            }
        }

        // Data konsultasi terbaru (10)
        $konsultasiTerbaru = Konsultasi::with(['anak.user', 'penyakit'])
            ->latest()
            ->limit(10)
            ->get();

        // Rekomendasi sederhana
        $rekomendasi = [];
        if ($distribusi['tinggi'] > $totalKonsultasi * 0.3) {
            $rekomendasi[] = '⚠️ Tingkat risiko tinggi cukup besar. Perlu evaluasi lebih lanjut dan edukasi ke orang tua.';
        }
        if ($totalKonsultasi > 100) {
            $rekomendasi[] = '📊 Sistem telah melakukan banyak konsultasi. Pertimbangkan untuk update basis pengetahuan secara berkala.';
        }
        if (empty($rekomendasi)) {
            $rekomendasi[] = '✅ Semua dalam keadaan baik. Terus pantau perkembangan sistem.';
        }

        return view('admin.laporan.index', compact(
            'totalUser',
            'totalAnak',
            'totalKonsultasi',
            'distribusi',
            'konsultasiTerbaru',
            'rekomendasi'
        ));
    }

    public function downloadPDF()
    {
        // Sama seperti index, untuk PDF
        $totalUser = User::count();
        $totalAnak = Anak::count();
        $totalKonsultasi = Konsultasi::count();

        $konsultasi = Konsultasi::with('penyakit')->get();
        $distribusi = [
            'rendah' => 0,
            'sedang' => 0,
            'tinggi' => 0,
            'lainnya' => 0
        ];

        foreach ($konsultasi as $k) {
            $nama = $k->penyakit->nama_penyakit ?? $k->kesimpulan ?? '';
            if (str_contains($nama, 'Ringan') || str_contains($k->kesimpulan ?? '', 'Rendah')) {
                $distribusi['rendah']++;
            } elseif (str_contains($nama, 'Sedang') || str_contains($k->kesimpulan ?? '', 'Sedang')) {
                $distribusi['sedang']++;
            } elseif (str_contains($nama, 'Berat') || str_contains($k->kesimpulan ?? '', 'Tinggi')) {
                $distribusi['tinggi']++;
            } else {
                $distribusi['lainnya']++;
            }
        }

        $konsultasiTerbaru = Konsultasi::with(['anak.user', 'penyakit'])
            ->latest()
            ->limit(10)
            ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'totalUser',
            'totalAnak',
            'totalKonsultasi',
            'distribusi',
            'konsultasiTerbaru'
        ));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('Laporan_Sistem_Pakar_Disleksia.pdf');
    }
}