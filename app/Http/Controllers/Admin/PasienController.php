<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anak; // Pastikan model yang digunakan adalah Anak
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    /**
     * Menampilkan daftar anak dengan relasi user (orang tua)
     */
    public function index()
    {
        // Menggunakan with('user') untuk menghindari n+1 query
        $anaks = Anak::with('user')->latest()->get(); 
        return view('admin.data.pasien.index', compact('anaks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'       => 'required|exists:users,id', // Harus memilih user/orang tua
            'nama_anak'     => 'required|string|max:255',
            'usia'          => 'required|integer',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        Anak::create($validated);

        return redirect()->route('admin.data.pasien.index')
            ->with('success', 'Data anak berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $anak = Anak::findOrFail($id);

        $validated = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nama_anak'     => 'required|string|max:255',
            'usia'          => 'required|integer',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $anak->update($validated);

        return redirect()->route('admin.data.pasien.index')
            ->with('success', 'Data anak berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $anak = Anak::findOrFail($id);
        $anak->delete();

        return redirect()->route('admin.data.pasien.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }
}