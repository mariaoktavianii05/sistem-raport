@extends('layouts.main')

@section('title', 'Tambah Nilai')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Tambah Data Nilai</h2>

    <div class="card p-4 shadow-sm rounded-3">
        <form action="{{ route('nilai.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-control" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mapel</label>
                <select name="mapel_id" class="form-control" required>
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($mapel as $m)
                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai Tugas</label>
                <input type="number" name="nilai_tugas" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai UTS</label>
                <input type="number" name="nilai_uts" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai UAS</label>
                <input type="number" name="nilai_uas" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-control" required>
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control"
                       placeholder="2023/2024" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
