<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnakController extends Controller
{
    /**
     * Display a listing of the anak.
     */
    public function index()
    {
        $anaks = Anak::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('user.anak.index', compact('anaks'));
    }

    /**
     * Store a newly created anak in storage.
     */
    public function store(Request $request)
    {
        // Validasi disesuaikan dengan kolom database Anda
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'usia' => 'required|integer|min:1',
        ]);

        Anak::create([
            'user_id' => Auth::id(),
            'nama_anak' => $request->nama_anak,
            'jenis_kelamin' => $request->jenis_kelamin,
            'usia' => $request->usia,
        ]);

        return redirect()->route('user.anak.index')
            ->with('success', 'Data anak berhasil ditambahkan.');
    }

    /**
     * Display the specified anak.
     */
    public function show($id)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->findOrFail($id);
            
        return view('user.anak.show', compact('anak'));
    }

    /**
     * Show the form for editing the specified anak.
     */
    public function edit($id)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.anak.edit', compact('anak'));
    }

    /**
     * Update the specified anak in storage.
     */
    public function update(Request $request, $id)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'usia' => 'required|integer|min:1',
        ]);

        $anak->update([
            'nama_anak' => $request->nama_anak,
            'jenis_kelamin' => $request->jenis_kelamin,
            'usia' => $request->usia,
        ]);

        return redirect()->route('user.anak.index')
            ->with('success', 'Data anak berhasil diperbarui.');
    }

    /**
     * Remove the specified anak from storage.
     */
    public function destroy($id)
    {
        $anak = Anak::where('user_id', Auth::id())
            ->findOrFail($id);
            
        // Cek apakah anak memiliki relasi konsultasi (jika ada)
        if ($anak->konsultasis()->exists()) {
            return redirect()->route('user.anak.index')
                ->with('error', 'Data anak tidak dapat dihapus karena sudah memiliki riwayat konsultasi.');
        }

        $anak->delete();

        return redirect()->route('user.anak.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }
}