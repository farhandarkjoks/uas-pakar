<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\KonsultasiDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    /**
     * Display a listing of konsultasi history.
     */
    public function index()
    {
        $konsultasis = Konsultasi::with('anak')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('user.konsultasi.index', compact('konsultasis'));
    }

    /**
     * Show the form for creating a new konsultasi.
     */
    public function create()
    {
        $anaks = Anak::where('user_id', Auth::id())->get();
        $gejalas = Gejala::orderBy('kode_gejala')->get();
        
        return view('user.konsultasi.create', compact('anaks', 'gejalas'));
    }

    /**
     * Store a newly created konsultasi in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'anak_id' => 'required|exists:anaks,id',
            'gejala_ids' => 'required|array|min:1',
            'gejala_ids.*' => 'exists:gejalas,id',
        ]);

        $anak = Anak::where('id', $request->anak_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $gejalas = Gejala::whereIn('id', $request->gejala_ids)->get();
        
        // ===== HITUNG TEOREMA BAYES =====
        $hasil = $this->hitungTeoremaBayes($gejalas);

        $konsultasi = Konsultasi::create([
            'user_id' => Auth::id(),
            'anak_id' => $anak->id,
            'hasil_bayes' => $hasil['probabilitas'],
            'kesimpulan' => $hasil['kesimpulan'],
            'status' => 'selesai',
        ]);

        foreach ($gejalas as $gejala) {
            KonsultasiDetail::create([
                'konsultasi_id' => $konsultasi->id,
                'gejala_id' => $gejala->id,
                'bobot' => $gejala->bobot,
            ]);
        }

        return redirect()->route('user.konsultasi.show', $konsultasi->id)
            ->with('success', 'Konsultasi berhasil dilakukan!');
    }

    /**
     * Display the specified konsultasi result.
     */
    public function show($id)
    {
        $konsultasi = Konsultasi::with(['anak', 'details.gejala'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
            
        return view('user.konsultasi.show', compact('konsultasi'));
    }

    /**
     * ================================================================
     * TEOREMA BAYES UNTUK SISTEM PAKAR
     * ================================================================
     * 
     * Rumus: P(H|E) = (P(E|H) × P(H)) / P(E)
     * 
     * Dimana:
     * - P(H|E)   = Probabilitas disleksia setelah melihat gejala (posterior)
     * - P(E|H)   = Probabilitas gejala muncul jika anak disleksia (likelihood)
     * - P(H)     = Probabilitas awal disleksia (prior)
     * - P(E)     = Probabilitas gejala muncul secara umum (evidence)
     */
    private function hitungTeoremaBayes($gejalas)
    {
        // ===== 1. PRIOR P(H) =====
        // Probabilitas awal disleksia (bisa dari data statistik)
        // Default 0.5 (50%) karena belum ada data sebelumnya
        $prior = 0.5;

        // ===== 2. LIKELIHOOD P(E|H) =====
        // Rata-rata bobot dari gejala yang dipilih
        // Bobot ini adalah nilai P(Gejala | Disleksia) dari pakar
        $totalBobot = 0;
        foreach ($gejalas as $gejala) {
            $totalBobot += $gejala->bobot;
        }
        $likelihood = $gejalas->count() > 0 ? $totalBobot / $gejalas->count() : 0;

        // ===== 3. EVIDENCE P(E) =====
        // Probabilitas gejala muncul secara umum
        // Dihitung dari rata-rata bobot semua gejala di database
        $semuaGejala = Gejala::all();
        $totalSemuaBobot = $semuaGejala->sum('bobot');
        $evidence = $semuaGejala->count() > 0 ? $totalSemuaBobot / $semuaGejala->count() : 0.5;

        // ===== 4. HITUNG POSTERIOR P(H|E) =====
        // P(H|E) = (P(E|H) × P(H)) / P(E)
        if ($evidence > 0) {
            $posterior = ($likelihood * $prior) / $evidence;
        } else {
            $posterior = 0;
        }

        // Batasi antara 0-1
        $posterior = min(max($posterior, 0), 1);
        $probabilitasPersen = round($posterior * 100, 2);

        // ===== 5. KESIMPULAN =====
        if ($posterior >= 0.75) {
            $kesimpulan = 'Risiko Tinggi - Segera konsultasikan ke ahli';
        } elseif ($posterior >= 0.40) {
            $kesimpulan = 'Risiko Sedang - Perlu pemantauan lebih lanjut';
        } else {
            $kesimpulan = 'Risiko Rendah - Perkembangan normal';
        }

        return [
            'probabilitas' => $probabilitasPersen,
            'kesimpulan' => $kesimpulan,
            'likelihood' => round($likelihood, 4),
            'evidence' => round($evidence, 4),
            'prior' => $prior,
            'posterior' => round($posterior, 4),
        ];
    }

    /**
     * Get gejala list for ajax request.
     */
    public function getGejala()
    {
        $gejalas = Gejala::select('id', 'kode_gejala', 'nama_gejala', 'bobot')->get();
        return response()->json($gejalas);
    }

    /**
     * Cancel/delete konsultasi.
     */
    public function destroy($id)
    {
        $konsultasi = Konsultasi::where('user_id', Auth::id())
            ->findOrFail($id);
            
        $konsultasi->delete();
        
        return redirect()->route('user.konsultasi.index')
            ->with('success', 'Konsultasi berhasil dihapus.');
    }
}