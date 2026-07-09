<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RiwayatKonsultasiController extends Controller
{
    public function index()
    {
        $riwayats = Konsultasi::with(['anak.user', 'anak', 'penyakit'])
            ->latest()
            ->paginate(10);

        return view('admin.riwayat.index', compact('riwayats'));
    }

    public function show($id)
    {
        try {
            $riwayat = Konsultasi::with([
                'anak.user',
                'anak',
                'details.gejala',
                'penyakit'
            ])->findOrFail($id);

            return response()->json($riwayat);

        } catch (\Exception $e) {
            Log::error('Error detail riwayat: ' . $e->getMessage());
            return response()->json([
                'error' => 'Gagal mengambil data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $riwayat = Konsultasi::findOrFail($id);
            $riwayat->delete();

            return redirect()->route('admin.riwayat.index')
                ->with('success', 'Data riwayat konsultasi berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.riwayat.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}