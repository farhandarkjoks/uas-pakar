<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    /**
     * Display a listing of the gejala.
     */
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala', 'asc')->get();
        return view('admin.gejala.index', compact('gejalas'));
    }

    /**
     * Show the form for creating a new gejala.
     */
    public function create()
    {
        return view('admin.gejala.create');
    }

    /**
     * Store a newly created gejala in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_gejala' => 'required|unique:gejalas,kode_gejala|max:10',
            'nama_gejala' => 'required|max:255',
            'bobot' => 'required|numeric|between:0,1',
        ]);

        Gejala::create([
            'kode_gejala' => $request->kode_gejala,
            'nama_gejala' => $request->nama_gejala,
            'bobot' => $request->bobot,
        ]);

        return redirect()->route('admin.gejala.index');
    }

    /**
     * Display the specified gejala.
     */
    public function show($id)
    {
        $gejala = Gejala::findOrFail($id);
        return view('admin.gejala.show', compact('gejala'));
    }

    /**
     * Show the form for editing the specified gejala.
     * Support both AJAX (JSON) and normal view.
     */
    public function edit($id)
    {
        $gejala = Gejala::findOrFail($id);
        
        // Jika request AJAX, return JSON
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'gejala' => $gejala
            ]);
        }
        
        return view('admin.gejala.edit', compact('gejala'));
    }

    /**
     * Update the specified gejala in storage.
     */
    public function update(Request $request, $id)
    {
        $gejala = Gejala::findOrFail($id);

        $request->validate([
            'kode_gejala' => 'required|max:10|unique:gejalas,kode_gejala,' . $id,
            'nama_gejala' => 'required|max:255',
            'bobot' => 'required|numeric|between:0,1',
        ]);

        $gejala->update([
            'kode_gejala' => $request->kode_gejala,
            'nama_gejala' => $request->nama_gejala,
            'bobot' => $request->bobot,
        ]);

        return redirect()->route('admin.gejala.index');
    }

    /**
     * Remove the specified gejala from storage.
     */
    public function destroy($id)
    {
        $gejala = Gejala::findOrFail($id);
        
        // Cek apakah gejala digunakan dalam konsultasi
        if ($gejala->konsultasiDetails()->count() > 0) {
            return redirect()->route('admin.gejala.index');
        }

        $gejala->delete();

        return redirect()->route('admin.gejala.index');
    }
}