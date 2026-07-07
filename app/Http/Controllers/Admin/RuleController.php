<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rule;
use App\Models\Penyakit;
use App\Models\Gejala;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index()
    {
        $rules = Rule::with(['penyakit', 'gejala'])->get();
        $penyakits = Penyakit::all();
        $gejalas = Gejala::all();
        return view('admin.rules.index', compact('rules', 'penyakits', 'gejalas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penyakit_id' => 'required|exists:penyakits,id',
            'gejala_id'   => 'required|exists:gejalas,id',
            'bobot'       => 'required|numeric|between:0,1',
        ]);

        Rule::create($validated);
        return redirect()->route('admin.rules.index')->with('success', 'Rule berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $rule = Rule::findOrFail($id);
        $validated = $request->validate([
            'penyakit_id' => 'required|exists:penyakits,id',
            'gejala_id'   => 'required|exists:gejalas,id',
            'bobot'       => 'required|numeric|between:0,1',
        ]);

        $rule->update($validated);
        return redirect()->route('admin.rules.index')->with('success', 'Rule berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Rule::findOrFail($id)->delete();
        return redirect()->route('admin.rules.index')->with('success', 'Rule berhasil dihapus!');
    }
}