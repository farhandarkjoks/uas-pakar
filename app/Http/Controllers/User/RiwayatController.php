<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Anak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // <-- Pindahkan ke sini

class RiwayatController extends Controller
{
    /**
     * Menampilkan daftar riwayat konsultasi user
     */
    public function index()
    {
        $anakIds = Anak::where('user_id', Auth::id())->pluck('id');
        
        $riwayats = Konsultasi::whereIn('anak_id', $anakIds)
            ->with(['anak', 'penyakit'])
            ->latest()
            ->paginate(10);
            
        return view('user.riwayat.index', compact('riwayats'));
    }

    /**
     * Menampilkan detail riwayat (via AJAX untuk modal)
     */
    public function show(Request $request, $id)
    {
        $anakIds = Anak::where('user_id', Auth::id())->pluck('id');

        $riwayat = Konsultasi::with([
            'anak',
            'details.gejala',
            'penyakit'
        ])
            ->where('id', $id)
            ->whereIn('anak_id', $anakIds)
            ->firstOrFail();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($riwayat);
        }

        return view('user.riwayat.show', compact('riwayat'));
    }

    /**
     * Download laporan hasil diagnosa dalam format PDF
     */
    public function downloadPDF($id)
    {
        // Pastikan data milik user yang login
        $anakIds = Anak::where('user_id', Auth::id())->pluck('id');

        $riwayat = Konsultasi::with([
            'anak',
            'details.gejala',
            'penyakit',
            'user'
        ])
        ->where('id', $id)
        ->whereIn('anak_id', $anakIds)
        ->firstOrFail();

        // Generate PDF
        $pdf = Pdf::loadView('user.riwayat.pdf', compact('riwayat'));
        $pdf->setPaper('A4', 'portrait');

        // Nama file
        $namaAnak = $riwayat->anak->nama_anak ?? 'anak';
        $tanggal = $riwayat->created_at->format('Y-m-d');
        $filename = "Laporan_Diagnosa_{$namaAnak}_{$tanggal}.pdf";

        return $pdf->download($filename);
    }
}