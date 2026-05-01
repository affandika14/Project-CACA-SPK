<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatifs = Alternatif::all();
        return view('admin.alternative.index', compact('alternatifs'));
    }

    // Implementasi Method: tambahAlternatif()
    public function store(Request $request)
    {
        Alternatif::create($request->all());
        return redirect()->back()->with('success', 'Alternatif berhasil ditambahkan.');
    }

    public function editValues()
{
    $alternatifs = Alternatif::all();
    $kriterias = Kriteria::all();
    $perhitungans = PerhitunganTOPSIS::all()->groupBy('id_alternatif');

    return view('admin.alternative.values', compact('alternatifs', 'kriterias', 'perhitungans'));
}

public function storeValues(Request $request)
{
    foreach ($request->nilai as $altId => $kriteriaValues) {
        foreach ($kriteriaValues as $kritId => $value) {
            PerhitunganTOPSIS::updateOrCreate(
                ['id_alternatif' => $altId, 'id_kriteria' => $kritId],
                ['nilai' => $value]
            );
        }
    }
    return redirect()->back()->with('success', 'Nilai rating alternatif berhasil disimpan.');
}

    public function edit($id)
{
    $alternatif = \App\Models\Alternatif::findOrFail($id);
    // Ubah dari 'admin.alternatif.edit' menjadi 'admin.alternative.edit'
    return view('admin.alternative.edit', compact('alternatif'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_alternatif' => 'required|string|max:255',
        'category' => 'required|in:Media Sosial,Ads Platform,Messenger,Search Engine,Marketplace',
        'deskripsi' => 'nullable',
    ]);

    $alternatif = \App\Models\Alternatif::findOrFail($id);
    $alternatif->update([
        'nama_alternatif' => $request->nama_alternatif,
        'category' => $request->category,
        'deskripsi' => $request->deskripsi,
    ]);

   return redirect()->route('alternative.index')->with('success', 'Data diperbarui');
}

    // Implementasi Method: hapusAlternatif()
    public function destroy($id)
    {
        Alternatif::destroy($id);
        return redirect()->back()->with('success', 'Alternatif dihapus.');
    }

}