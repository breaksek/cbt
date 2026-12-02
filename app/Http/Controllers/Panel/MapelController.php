<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = Mapel::orderBy('kode_mapel')->get();
        return view('panel.mapel.index', compact('mapel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', 'unique:mapel,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:100'],
        ]);

        Mapel::create($validated);

        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Mapel $mapel)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', 'unique:mapel,kode_mapel,' . $mapel->id],
            'nama_mapel' => ['required', 'string', 'max:100'],
        ]);

        $mapel->update($validated);

        return back()->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
