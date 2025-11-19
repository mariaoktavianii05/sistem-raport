<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | E-Raport</title>

    {{-- Bootstrap & Icon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #0d6efd;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding-top: 20px;
            transition: all 0.3s;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 12px;
        }
        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        .sidebar a.active {
            background-color: white;
            color: #0d6efd;
            font-weight: 600;
        }
        .content {
            margin-left: 250px;
            padding: 25px;
        }
        .sidebar-header {
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 20px;
        }
        .logout-btn {
            position: absolute;
            bottom: 20px;
            width: 100%;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <div class="sidebar-header">E-Raport</div>

        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
        <a href="{{ route('guru.index') }}" class="{{ request()->is('guru*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i> Guru
        </a>
        <a href="{{ route('kelas.index') }}" class="{{ request()->is('kelas*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Kelas
        </a>
        <a href="{{ route('siswa.index') }}" class="{{ request()->is('siswa*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Siswa
        </a>
        <a href="{{ route('mapel.index') }}" class="{{ request()->is('mapel*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> Mapel
        </a>
        <a href="{{ route('nilai.index') }}" class="{{ request()->is('nilai*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Nilai
        </a>
        <a href="{{ route('raport.index') }}" class="{{ request()->is('raport*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Raport
        </a>
        <a href="{{ route('tahun-ajaran.index') }}" class="{{ request()->is('tahunajaran*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i> Tahun Ajaran
        </a>

        <div class="logout-btn">
            <a href="{{ route('logout') }}">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </div>

    {{-- Konten --}}
    <div class="content">
        @yield('content')
    </div>

    {{-- Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
