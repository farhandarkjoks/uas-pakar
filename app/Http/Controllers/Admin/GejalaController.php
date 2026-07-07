<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala', 'asc')->get();
        return view('admin.gejala.index', compact('gejalas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gejala' => 'required|unique:gejalas,kode_gejala|max:10',
            'nama_gejala' => 'required|max:255',
        ]);

        Gejala::create($validated);

        return redirect()->route('admin.gejala.index')->with('success', 'Gejala berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $gejala = Gejala::findOrFail($id);

        // Respon JSON untuk AJAX
        return response()->json([
            'success' => true,
            'gejala' => $gejala
        ]);
    }

    public function update(Request $request, $id)
    {
        $gejala = Gejala::findOrFail($id);

        $validated = $request->validate([
            'kode_gejala' => 'required|max:10|unique:gejalas,kode_gejala,' . $id,
            'nama_gejala' => 'required|max:255',
        ]);

        $gejala->update($validated);

        return redirect()->route('admin.gejala.index')->with('success', 'Gejala berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $gejala = Gejala::findOrFail($id);
        
        // Cek apakah gejala sedang dipakai di konsultasi
        if ($gejala->konsultasiDetails()->exists()) {
            return redirect()->route('admin.gejala.index')
                ->with('error', 'Gejala tidak bisa dihapus karena sedang digunakan dalam data konsultasi!');
        }

        $gejala->delete();

        return redirect()->route('admin.gejala.index')->with('success', 'Gejala berhasil dihapus!');
    }
}