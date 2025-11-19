<?php

namespace App\Http\Controllers;

use App\Models\Raport;
use App\Models\Siswa;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RaportController extends Controller
{
    // Tampilkan semua raport
    public function index()
    {
        $raports = Raport::with(['siswa.kelas'])->get();
        return view('raport.index', compact('raports'));
    }

    // Form tambah raport
public function create()
{
    // Siswa hanya bisa buat raport untuk diri sendiri
    $user = auth()->user();
    if ($user->role != 'siswa') abort(403);
    // Jika di db siswa_id sama dengan user->id
    return view('raport.create'); // Form input raport
}

    // Simpan raport baru
public function store(Request $request)
{
    $user = auth()->user();
    if ($user->role != 'siswa') abort(403);
    // Validasi dsb
    Raport::create([
        'siswa_id' => $user->id, // id user (siswa)
        'tahun_ajaran' => $request->tahun_ajaran,
        'semester' => $request->semester,
        // Data lain
    ]);
    // Redirect
}

    // Hapus raport
    public function destroy($id)
    {
        Raport::destroy($id);
        return redirect()->route('raport.index')->with('success', 'Raport berhasil dihapus!');
    }

    // Cetak PDF raport
    public function cetakPdf($id)
    {
        $raport = Raport::with(['siswa.kelas'])->findOrFail($id);

        // Ambil semua nilai siswa untuk semester & tahun ajaran ini
        $nilaiRows = Nilai::with('mapel')
            ->where('siswa_id', $raport->siswa_id)
            ->where('semester', $raport->semester)
            ->where('tahun_ajaran', $raport->tahun_ajaran)
            ->get();

        // Hitung rata-rata keseluruhan
        $rata = null;
        if ($nilaiRows->isNotEmpty()) {
            $perMapelAvg = $nilaiRows->map(function($r) {
                return ($r->nilai_tugas + $r->nilai_uts + $r->nilai_uas) / 3;
            });
            $rata = round($perMapelAvg->avg(), 2);
        }

        // Load view PDF
        $pdf = PDF::loadView('raport.pdf', compact('raport','nilaiRows','rata'));

        // Download PDF
        return $pdf->download('Raport_'.$raport->siswa->nama.'.pdf');
    }
}
