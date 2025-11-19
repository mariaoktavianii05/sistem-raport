<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;

class DashboardController extends Controller
{
public function index()
{
    $jumlahGuru = Guru::count();
    $jumlahSiswa = Siswa::count();
    $jumlahKelas = Kelas::count();

    return view('dashboard', compact('jumlahGuru', 'jumlahSiswa', 'jumlahKelas'));
}
}
