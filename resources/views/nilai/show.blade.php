@extends('layouts.main')

@section('title', 'Nilai Siswa')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Nilai Siswa: {{ $siswa->nama }}</h2>
    <p>Semester: {{ $semester }} | Tahun Ajaran: {{ $tahun }}</p>

    <div class="card shadow-sm p-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mapel</th>
                    <th>Nilai Tugas</th>
                    <th>Nilai UTS</th>
                    <th>Nilai UAS</th>
                    <th>Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nilaiSiswa as $nilai)
                    <tr>
                        <td>{{ $nilai->mapel->nama_mapel }}</td>
                        <td>{{ $nilai->nilai_tugas }}</td>
                        <td>{{ $nilai->nilai_uts }}</td>
                        <td>{{ $nilai->nilai_uas }}</td>
                        <td>{{ round(($nilai->nilai_tugas + $nilai->nilai_uts + $nilai->nilai_uas)/3, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Rata-rata keseluruhan: {{ round($rata, 2) }}</strong></p>
    </div>

    <a href="{{ route('nilai.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
