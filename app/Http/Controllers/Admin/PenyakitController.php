<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyakit;
use Illuminate\Http\Request;

class PenyakitController extends Controller
{
    /**
     * Menampilkan daftar penyakit.
     */
    public function index()
    {
        $penyakits = Penyakit::all();
        return view('admin.penyakit.index', compact('penyakits'));
    }

    /**
     * Menampilkan form tambah penyakit.
     */
    public function create()
    {
        return view('admin.penyakit.create');
    }

    /**
     * Menyimpan penyakit baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_penyakit' => 'required|unique:penyakits,kode_penyakit|max:10',
            'nama_penyakit' => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'solusi'        => 'nullable|string',
        ]);

        Penyakit::create($validated);

        return redirect()->route('admin.penyakit.index')->with('success', 'Penyakit berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail penyakit.
     */
    public function show(string $id)
    {
        $penyakit = Penyakit::findOrFail($id);
        return view('admin.penyakit.show', compact('penyakit'));
    }

    /**
     * Menampilkan form edit penyakit.
     */
    public function edit(string $id)
    {
        $penyakit = Penyakit::findOrFail($id);
        return view('admin.penyakit.edit', compact('penyakit'));
    }

    /**
     * Mengupdate data penyakit.
     */
    public function update(Request $request, string $id)
    {
        $penyakit = Penyakit::findOrFail($id);
        
        $validated = $request->validate([
            'kode_penyakit' => 'required|unique:penyakits,kode_penyakit,'.$id,
            'nama_penyakit' => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'solusi'        => 'nullable|string',
        ]);

        $penyakit->update($validated);

        return redirect()->route('admin.penyakit.index')->with('success', 'Penyakit berhasil diperbarui!');
    }

    /**
     * Menghapus penyakit.
     */
    public function destroy(string $id)
    {
        Penyakit::destroy($id);
        return redirect()->route('admin.penyakit.index')->with('success', 'Penyakit berhasil dihapus!');
    }
}