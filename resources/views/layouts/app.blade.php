<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Nilai & Raport</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Sistem Raport</a>
            <div>
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-light btn-sm">Siswa</a>
                <a href="{{ route('guru.index') }}" class="btn btn-outline-light btn-sm">Guru</a>
                <a href="{{ route('mapel.index') }}" class="btn btn-outline-light btn-sm">Mapel</a>
                <a href="{{ route('nilai.index') }}" class="btn btn-outline-light btn-sm">Nilai</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
