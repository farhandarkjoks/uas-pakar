<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Gejala;
use App\Models\KonsultasiDetail;
use App\Models\Konsultasi;
use App\Models\Rule;
use App\Models\Penyakit;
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
        // 1. Validasi: Pastikan input gejala dan anak ada
        $request->validate([
            'anak_id' => 'required',
            'gejala' => 'required|array'
        ]);

        $gejalaDipilih = $request->input('gejala');

        // 2. Hitung Bayes sesuai rumus resmi modul kampus
        $analisis = $this->kalkulasiBayesDinamis($gejalaDipilih);

        // 3. Simpan Konsultasi Utama dengan ID Penyakit hasil hitungan riil
        $konsultasi = Konsultasi::create([
            'anak_id'     => $request->anak_id,
            'penyakit_id' => $analisis['penyakit_id_terpilih'], 
            'hasil_bayes' => $analisis['nilai_tertinggi'],
            'kesimpulan'  => $analisis['penyakit_terbesar'],
            'keterangan'  => 'Diagnosa otomatis: ' . $analisis['penyakit_terbesar'],
        ]);

        // 4. Simpan Detail Gejala yang dialami
        foreach ($gejalaDipilih as $gejalaId) {
            KonsultasiDetail::create([
                'konsultasi_id' => $konsultasi->id,
                'gejala_id'     => $gejalaId,
            ]);
        }

        return redirect()->route('user.konsultasi.hasil', $konsultasi->id);
    }

    public function hasil($id)
    {
        $konsultasi = Konsultasi::with(['anak', 'details.gejala', 'penyakit'])->findOrFail($id);
        return view('user.konsultasi.hasil', compact('konsultasi'));
    }

    public function detailPerhitungan($id)
    {
        $konsultasi = Konsultasi::with(['anak', 'details.gejala', 'penyakit'])->findOrFail($id);
        
        // Ambil daftar ID gejala yang dipilih pada sesi ini
        $gejalaTerpilihIds = $konsultasi->details->pluck('gejala_id')->toArray();

        // Ambil data master untuk kebutuhan perulangan terstruktur di view
        $daftarPenyakit = Penyakit::all();
        $allRules = Rule::with(['gejala', 'penyakit'])->get();

        // Panggil helper perhitungan untuk menyinkronkan data ringkasan akhir di tabel komparasi
        $analisis = $this->kalkulasiBayesDinamis($gejalaTerpilihIds);

        return view('user.konsultasi.detail_perhitungan', [
            'konsultasi'        => $konsultasi,
            'allRules'          => $allRules,
            'daftarPenyakit'    => $daftarPenyakit,
            'gejalaTerpilihIds' => $gejalaTerpilihIds,
            'penyakitTerbesar'  => $analisis['penyakit_terbesar'],
            'nilaiTertinggi'    => $analisis['nilai_tertinggi']
        ]);
    }

    public function downloadPdf($id)
    {
        $konsultasi = Konsultasi::with(['anak', 'details.gejala', 'penyakit'])->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.konsultasi.pdf', compact('konsultasi'));
        return $pdf->download('Hasil_Diagnosa_' . str_replace(' ', '_', $konsultasi->anak->nama_anak) . '.pdf');
    }

    /**
     * Helper Logika Perhitungan Inti Teorema Bayes Sesuai Panduan Kampus
     */
private function kalkulasiBayesDinamis($gejalaDipilih)
{
    $allRules = Rule::with('gejala')->get();
    $daftarPenyakit = Penyakit::all();

    if ($daftarPenyakit->isEmpty() || empty($gejalaDipilih)) {
        return [
            'nilai_tertinggi' => 0,
            'penyakit_id_terpilih' => null,
            'penyakit_terbesar' => 'Tidak Terdeteksi'
        ];
    }

    $nilaiTertinggi = 0;
    $penyakitIdTerpilih = null;
    $penyakitTerbesar = 'Tidak Terdeteksi';

    foreach ($daftarPenyakit as $penyakit) {
        $pId = $penyakit->id;

        // Ambil semua rule untuk penyakit ini (semua gejala, tidak hanya yang dipilih)
        $rulesPenyakit = $allRules->where('penyakit_id', $pId);

        if ($rulesPenyakit->isEmpty()) {
            continue;
        }

        // --- TAHAP 1: Hitung Total H (Σ H) untuk semua gejala penyakit ini ---
        $totalH = $rulesPenyakit->sum('bobot');
        if ($totalH == 0) {
            continue;
        }

        // --- TAHAP 2: Hitung P(H) untuk setiap gejala ---
        $arrayPH = [];
        foreach ($rulesPenyakit as $rule) {
            $gejalaId = $rule->gejala_id;
            $nilaiH = $rule->bobot;
            $arrayPH[$gejalaId] = $nilaiH / $totalH;
        }

        // --- TAHAP 3: Hitung Probabilitas Evidence = Σ (E_i * P(H_i)) ---
        // E_i = 1 jika gejala dipilih, 0 jika tidak
        $probEvidence = 0;
        $arrayE = [];
        foreach ($rulesPenyakit as $rule) {
            $gejalaId = $rule->gejala_id;
            $E = in_array($gejalaId, $gejalaDipilih) ? 1 : 0;
            $arrayE[$gejalaId] = $E;
            $probEvidence += $E * $arrayPH[$gejalaId];
        }

        if ($probEvidence == 0) {
            continue; // Tidak ada gejala yang dipilih untuk penyakit ini
        }

        // --- TAHAP 4: Hitung Posterior P(H|E) = (E_i * P(H_i)) / ProbEvidence ---
        $arrayPosterior = [];
        foreach ($rulesPenyakit as $rule) {
            $gejalaId = $rule->gejala_id;
            $posterior = ($arrayE[$gejalaId] * $arrayPH[$gejalaId]) / $probEvidence;
            $arrayPosterior[$gejalaId] = $posterior;
        }

        // --- TAHAP 5: Hitung Hasil Diagnosa (HD) = Σ (Posterior_i * H_i) * 100% ---
        // Hanya untuk gejala yang dipilih (karena E=0 kontribusi nol)
        $totalHD = 0;
        foreach ($rulesPenyakit as $rule) {
            $gejalaId = $rule->gejala_id;
            if (in_array($gejalaId, $gejalaDipilih)) {
                $totalHD += $arrayPosterior[$gejalaId] * $rule->bobot;
            }
        }

        $persentaseAkhir = round($totalHD * 100, 2);

        // Pilih yang tertinggi
        if ($persentaseAkhir > $nilaiTertinggi) {
            $nilaiTertinggi = $persentaseAkhir;
            $penyakitIdTerpilih = $pId;
            $penyakitTerbesar = $penyakit->nama_penyakit;
        }
    }

    // Fallback jika tidak ada hasil
    if (!$penyakitIdTerpilih) {
        $fallback = $daftarPenyakit->first();
        $penyakitIdTerpilih = $fallback->id;
        $penyakitTerbesar = $fallback->nama_penyakit;
        $nilaiTertinggi = 0;
    }

    return [
        'nilai_tertinggi' => $nilaiTertinggi,
        'penyakit_id_terpilih' => $penyakitIdTerpilih,
        'penyakit_terbesar' => $penyakitTerbesar
    ];
}
}