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
            ->get();
            
        return view('user.anak.index', compact('anaks'));
    }

    /**
     * Show the form for creating a new anak.
     */
    public function create()
    {
        return view('user.anak.create');
    }

    /**
     * Store a newly created anak in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'umur' => 'nullable|integer|min:1',
            'kelas' => 'nullable|string|max:50',
            'sekolah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'nama_orangtua' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        Anak::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'umur' => $request->umur,
            'kelas' => $request->kelas,
            'sekolah' => $request->sekolah,
            'alamat' => $request->alamat,
            'nama_orangtua' => $request->nama_orangtua,
            'no_telepon' => $request->no_telepon,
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
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'umur' => 'nullable|integer|min:1',
            'kelas' => 'nullable|string|max:50',
            'sekolah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'nama_orangtua' => 'nullable|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        $anak->update([
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'umur' => $request->umur,
            'kelas' => $request->kelas,
            'sekolah' => $request->sekolah,
            'alamat' => $request->alamat,
            'nama_orangtua' => $request->nama_orangtua,
            'no_telepon' => $request->no_telepon,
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
            
        // Cek apakah anak memiliki riwayat konsultasi
        if ($anak->konsultasis()->count() > 0) {
            return redirect()->route('user.anak.index')
                ->with('error', 'Data anak tidak dapat dihapus karena sudah memiliki riwayat konsultasi.');
        }

        $anak->delete();

        return redirect()->route('user.anak.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }
}