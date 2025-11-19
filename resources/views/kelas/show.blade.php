@extends('layouts.main')

@section('title', 'Detail Kelas')

@section('content')
<div class="container-fluid px-4">

    <h2 class="mb-3">Kelas: {{ $kelas->nama_kelas }}</h2>
    <h5 class="text-muted mb-4">
        Wali Kelas: {{ $kelas->wali->nama ?? '-' }}
    </h5>

    <a href="{{ route('kelas.index') }}" class="btn btn-secondary mb-3">
        ← Kembali
    </a>

    <div class="card shadow-sm rounded-3">
        <div class="card-header bg-primary text-white">
            <strong>Daftar Siswa di Kelas Ini</strong>
        </div>

        <div class="card-body">
            @if($kelas->siswa->count() == 0)
                <p class="text-muted text-center mb-0">
                    Belum ada siswa yang terdaftar di kelas ini.
                </p>
            @else
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Email</th>
                            <th>No HP</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($kelas->siswa as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->email ?? '-' }}</td>
                            <td>{{ $s->no_hp ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</div>
@endsection
