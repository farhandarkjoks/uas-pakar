<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;

class RiwayatKonsultasiController extends Controller
{
    /**
     * Menampilkan semua data riwayat konsultasi dari semua user (untuk Admin)
     */
    public function index()
    {
        // Mengambil riwayat terbaru beserta data user dan data anak
        $riwayats = Konsultasi::with(['user', 'anak'])
            ->latest()
            ->paginate(10);

        return view('admin.riwayat.index', compact('riwayats'));
    }

    /**
     * Menampilkan detail hasil dari satu konsultasi/tes spesifik beserta daftar gejalanya
     */
    public function show($id)
    {
        // Mengambil data konsultasi beserta user, anak, dan detail gejala yang dipilih (Nested Eager Loading)
        $riwayat = Konsultasi::with(['user', 'anak', 'details.gejala'])->findOrFail($id);

        // Jika request datang dari AJAX (biasanya untuk kebutuhan render data ke Modal Tailwind/Bootstrap)
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $riwayat
            ]);
        }

        // Jika menggunakan halaman biasa (bukan modal)
        return view('admin.riwayat.show', compact('riwayat'));
    }

    /**
     * Menghapus data riwayat konsultasi jika diperlukan oleh admin
     */
    public function destroy($id)
    {
        $riwayat = Konsultasi::findOrFail($id);
        $riwayat->delete();

        return redirect()->route('admin.riwayat.index')->with('success', 'Data riwayat konsultasi berhasil dihapus!');
    }
}