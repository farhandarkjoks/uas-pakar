<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;

class RiwayatKonsultasiController extends Controller
{
    /**
     * Menampilkan semua data riwayat konsultasi (Admin)
     */
    public function index()
    {
        // Eager loading user dan anak. 
        // Jika data relasi tidak ditemukan, Laravel akan memberikan null, 
        // yang nanti akan kita handle di view dengan operator null-safe (?->)
        $riwayats = Konsultasi::with(['user', 'anak'])
            ->latest()
            ->paginate(10);

        return view('admin.riwayat.index', compact('riwayats'));
    }

    /**
     * Menampilkan detail konsultasi
     */
    public function show($id)
    {
        // Menggunakan findOrFail agar otomatis mengeluarkan error 404 jika ID tidak ditemukan
        $riwayat = Konsultasi::with(['user', 'anak', 'details.gejala'])->findOrFail($id);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $riwayat
            ]);
        }

        return view('admin.riwayat.show', compact('riwayat'));
    }

    /**
     * Menghapus data riwayat
     */
    public function destroy($id)
    {
        try {
            $riwayat = Konsultasi::findOrFail($id);
            $riwayat->delete();

            return redirect()->route('admin.riwayat.index')
                ->with('success', 'Data riwayat konsultasi berhasil dihapus!');
        } catch (\Exception $e) {
            // Log error jika perlu: \Log::error($e->getMessage());
            return redirect()->route('admin.riwayat.index')
                ->with('error', 'Gagal menghapus data: Terjadi kesalahan pada sistem.');
        }
    }
}