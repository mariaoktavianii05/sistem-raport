<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::with('guru')->get();
        return view('mapel.index', compact('mapels'));
    }

    public function create()
    {
        $gurus = Guru::all();
        return view('mapel.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kode_mapel' => 'required|string|max:50',
            'guru_id'    => 'nullable|exists:guru,id',
        ]);

        Mapel::create($request->all());

        return redirect()->route('mapel.index')
            ->with('success', 'Mapel berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        $gurus = Guru::all();

        return view('mapel.edit', compact('mapel', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kode_mapel' => 'required|string|max:50',
            'guru_id'    => 'nullable|exists:guru,id',
        ]);

        $mapel->update($request->all());

        return redirect()->route('mapel.index')
            ->with('success', 'Mapel berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Mapel::destroy($id);

        return redirect()->route('mapel.index')
            ->with('success', 'Mapel berhasil dihapus!');
    }
}
