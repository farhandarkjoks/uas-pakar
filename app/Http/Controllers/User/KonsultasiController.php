<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\KonsultasiDetail;
use App\Models\Rule; // Pastikan model ini sesuai dengan nama model tabel pengetahuan Anda
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    public function index()
    {
        $konsultasis = Konsultasi::with('anak')
            ->whereHas('anak', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->paginate(10);
            
        $anaks = Anak::where('user_id', Auth::id())->get();
        $gejalas = Gejala::all(); 
        
        return view('user.konsultasi.index', compact('konsultasis', 'anaks', 'gejalas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anak_id' => 'required|exists:anaks,id',
            'gejala_ids' => 'required|array|min:1',
        ]);

        // Mengambil gejala dan menambahkan atribut 'bobot' dari tabel Rule/Pengetahuan
        $gejalasRaw = Gejala::whereIn('id', $request->gejala_ids)->get();
        $gejalas = $gejalasRaw->map(function ($gejala) {
            $rule = Rule::where('gejala_id', $gejala->id)->first();
            $gejala->bobot = $rule ? $rule->bobot : 0;
            return $gejala;
        });
        
        // 1. Perhitungan Bayes
        $hasil = $this->hitungTeoremaBayes($gejalas);

        // 2. Daftar solusi
        $solusiList = [
            'Risiko Rendah' => 'Hasil menunjukkan anak berada pada kategori risiko rendah. Tetap berikan stimulasi literasi yang menyenangkan di rumah dan bacakan buku cerita secara rutin.',
            'Risiko Sedang'  => 'Hasil menunjukkan anak berada pada kategori risiko sedang. Disarankan untuk memberikan pendampingan belajar yang lebih intensif, menggunakan metode visual, dan memantau perkembangan secara berkala.',
            'Risiko Tinggi'  => 'Hasil menunjukkan anak berada pada kategori risiko tinggi. Sangat disarankan untuk segera melakukan konsultasi dengan tenaga ahli seperti psikolog atau terapis untuk pemeriksaan lebih lanjut agar mendapatkan penanganan yang tepat.'
        ];

        // 3. Simpan ke database
        $konsultasi = Konsultasi::create([
            'anak_id' => $request->anak_id,
            'hasil_bayes' => $hasil['probabilitas'],
            'kesimpulan' => $hasil['kesimpulan'],
            'keterangan' => 'Diagnosa dilakukan pada ' . now()->format('d M Y H:i'),
        ]);

        // 4. Simpan detail gejala dengan bobot yang sudah diambil
        foreach ($gejalas as $gejala) {
            KonsultasiDetail::create([
                'konsultasi_id' => $konsultasi->id,
                'gejala_id' => $gejala->id,
                'bobot' => $gejala->bobot,
            ]);
        }

        $solusi = $solusiList[$hasil['kesimpulan']] ?? 'Informasi saran tidak tersedia.';

        return view('user.konsultasi.hasil', compact('konsultasi', 'hasil', 'solusi'));
    }

    private function hitungTeoremaBayes($gejalas) 
    {
        if ($gejalas->isEmpty()) {
            return ['probabilitas' => 0, 'kesimpulan' => 'Risiko Rendah'];
        }

        // Ambil total bobot dari semua kemungkinan gejala di tabel Rule
        $totalBobotSemua = Rule::sum('bobot') ?: 1; 
        $totalBobotDipilih = $gejalas->sum('bobot');
        
        // Perhitungan: (Bobot User / Total Bobot Sistem) * 100 * Pengali
        $probabilitas = ($totalBobotDipilih / $totalBobotSemua) * 100 * 2.5;
        $probabilitas = min(max($probabilitas, 0), 100);
        
        $kesimpulan = 'Risiko Rendah';
        if ($probabilitas >= 75) {
            $kesimpulan = 'Risiko Tinggi';
        } elseif ($probabilitas >= 40) {
            $kesimpulan = 'Risiko Sedang';
        }

        return [
            'probabilitas' => round($probabilitas, 2),
            'kesimpulan' => $kesimpulan,
        ];
    }
}