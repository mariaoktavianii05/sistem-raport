<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    // =======================
    // INDEX
    // =======================
    public function index()
    {
        $tahunAjaran = TahunAjaran::orderBy('tahun', 'asc')->get();
        return view('tahun.index', compact('tahunAjaran'));
    }

    // =======================
    // CREATE
    // =======================
    public function create()
    {
        return view('tahun.create');
    }

    // =======================
    // STORE
    // =======================
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|string|max:20|unique:tahun_ajaran,tahun',
        ], [
            'tahun.unique' => 'Tahun ajaran ini sudah ada, silakan gunakan yang lain.'
        ]);

        TahunAjaran::create([
            'tahun' => $request->tahun,
            'status' => 'nonaktif', // default nonaktif
        ]);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan!');
    }

    // =======================
    // EDIT
    // =======================
    public function edit($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        return view('tahun.edit', compact('tahunAjaran'));
    }

    // =======================
    // UPDATE
    // =======================
    public function update(Request $request, $id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);

        $request->validate([
            'tahun' => 'required|string|max:20|unique:tahun_ajaran,tahun,' . $id,
        ], [
            'tahun.unique' => 'Tahun ajaran ini sudah ada, silakan gunakan yang lain.'
        ]);

        $tahunAjaran->update([
            'tahun' => $request->tahun,
        ]);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui!');
    }

    // =======================
    // DELETE
    // =======================
    public function destroy($id)
    {
        TahunAjaran::destroy($id);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus!');
    }

    // =======================
    // SET TAHUN AJARAN AKTIF
    // =======================
    public function setActive($id)
    {
        // Nonaktifkan semua tahun
        TahunAjaran::where('status', 'aktif')->update(['status' => 'nonaktif']);

        // Aktifkan tahun yang dipilih
        TahunAjaran::where('id', $id)->update(['status' => 'aktif']);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Tahun ajaran aktif berhasil diganti!');
    }
}
