<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DokterController extends Controller
{
    /**
     * Menampilkan halaman data dokter
     */
    public function index()
    {
        // Jika hanya 1 dokter, ambil yang pertama
        // Jika banyak dokter, sebaiknya pakai paginate atau getAll
        $dokter = Dokter::first();
        
        // Jika tidak ada dokter, redirect ke init
        if (!$dokter) {
            return redirect()->route('admin.data.dokter.init')
                ->with('info', 'Silakan inisialisasi data dokter terlebih dahulu.');
        }

        return view('admin.data.dokter.index', compact('dokter'));
    }

    /**
     * Update profil dokter
     */
    public function update(Request $request, $id)
    {
        $dokter = Dokter::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'sejarah_sekolah' => 'nullable|string',
            'riwayat_kerja' => 'nullable|string',
            'tempat_kerja_sekarang' => 'nullable|string|max:255',
            'tentang' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
        ], [
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus: jpeg, png, jpg, gif, webp, atau avif.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        try {
            // Karena model sudah punya mutator setFotoAttribute,
            // kita bisa langsung assign semua data termasuk foto
            $dokter->update($validated);

            return redirect()
                ->route('admin.data.dokter.index')
                ->with('success', 'Profil dokter berhasil diperbarui!');
                
        } catch (\Exception $e) {
            Log::error('Error updating dokter: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    /**
     * Inisialisasi data dokter default jika belum ada
     */
    public function init()
    {
        // Cek apakah sudah ada data dokter
        if (Dokter::count() > 0) {
            return redirect()->route('admin.data.dokter.index')
                ->with('info', 'Data dokter sudah ada.');
        }

        try {
            Dokter::create([
                'nama' => 'Dr. Default',
                'spesialisasi' => 'Psikolog Anak',
                'no_telp' => '081234567890',
                'alamat' => 'Jl. Contoh No. 1',
                'status' => 'aktif',
                'tentang' => 'Deskripsi tentang dokter akan ditampilkan di sini.',
            ]);

            return redirect()->route('admin.data.dokter.index')
                ->with('success', 'Data dokter default berhasil dibuat!');
                
        } catch (\Exception $e) {
            Log::error('Error initializing dokter: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat membuat data default.');
        }
    }

    /**
     * Hapus foto dokter (opsional - jika ingin fitur hapus foto terpisah)
     */
    public function deleteFoto($id)
    {
        $dokter = Dokter::findOrFail($id);

        if ($dokter->foto && Storage::disk('public')->exists($dokter->foto)) {
            Storage::disk('public')->delete($dokter->foto);
        }

        $dokter->update(['foto' => null]);

        return redirect()
            ->back()
            ->with('success', 'Foto berhasil dihapus!');
    }
}