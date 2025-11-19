@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex align-items-center mb-4">
        <img src="{{ asset('images/smansa.png') }}" alt="Logo Sekolah" class="me-3" style="height:70px;">
        <div>
        <p     class="h3 mb-1">Selamat Datang di E-Raport SMA Negeri 1
        </p>
</div>
    </div>

    <div class="row g-4">
        <!-- Guru -->
        <div class="col-md-4 col-lg-3">
            <a href="{{ route('guru.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #1E90FF, #00BFFF); transition: transform 0.3s, box-shadow 0.3s;">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-person-badge display-4 mb-3" style="transition: transform 0.3s;"></i>
                        <h5 class="card-title mb-1">Guru</h5>
                        <h2 class="fw-bold">{{ $jumlahGuru ?? 0 }}</h2>
                    </div>
                </div>
            </a>
        </div>

        <!-- Siswa -->
        <div class="col-md-4 col-lg-3">
            <a href="{{ route('siswa.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #28a745, #3cb371); transition: transform 0.3s, box-shadow 0.3s;">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-people display-4 mb-3" style="transition: transform 0.3s;"></i>
                        <h5 class="card-title mb-1">Siswa</h5>
                        <h2 class="fw-bold">{{ $jumlahSiswa ?? 0 }}</h2>
                    </div>
                </div>
            </a>
        </div>

        <!-- Kelas -->
        <div class="col-md-4 col-lg-3">
            <a href="{{ route('kelas.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #FFC107, #FFD700); transition: transform 0.3s, box-shadow 0.3s;">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-building display-4 mb-3" style="transition: transform 0.3s;"></i>
                        <h5 class="card-title mb-1">Kelas</h5>
                        <h2 class="fw-bold">{{ $jumlahKelas ?? 0 }}</h2>
                    </div>
                </div>
            </a>
        </div>

        <!-- Raport -->
        <div class="col-md-4 col-lg-3">
            <a href="{{ route('raport.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #FF6F61, #FF8C69); transition: transform 0.3s, box-shadow 0.3s;">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-file-earmark-text display-4 mb-3" style="transition: transform 0.3s;"></i>
                        <h5 class="card-title mb-1">Raport</h5>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Tambahkan script hover -->
<style>
body {
    background-color: #dcf3f5ff; /* beige seperti kertas */
    background-image: linear-gradient(to right, rgba(0,0,0,0.02) 1px, transparent 1px),
                      linear-gradient(to bottom, rgba(0,0,0,0.02) 1px, transparent 1px);
    background-size: 40px 40px; /* grid tipis */
}

.card {
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.25);
}

.card:hover i {
    transform: scale(1.2);
}
</style>

@endsection
