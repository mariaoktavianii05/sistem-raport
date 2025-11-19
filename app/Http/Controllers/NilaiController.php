<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::with(['siswa','kelas','mapel'])->get();
        return view('nilai.index', compact('nilai'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $mapel = Mapel::all();

        return view('nilai.create', compact('siswa', 'kelas', 'mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'kelas_id' => 'required',
            'mapel_id' => 'required',
            'nilai_tugas' => 'nullable',
            'nilai_uts' => 'nullable',
            'nilai_uas' => 'nullable',
            'semester' => 'required',
            'tahun_ajaran' => 'required'
        ]);

        Nilai::create($request->all());
        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $mapel = Mapel::all();

        return view('nilai.edit', compact('nilai','siswa','kelas','mapel'));
    }

    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->update($request->all());

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil diupdate!');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();

        return redirect()->route('nilai.index')->with('success','Data nilai berhasil dihapus!');
    }
}
