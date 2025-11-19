@extends('layouts.main')

@section('title', 'Tambah Raport')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Tambah Raport</h2>

    <div class="card p-4 shadow-sm rounded-3">
        <form action="{{ route('raport.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas->nama_kelas ?? '-' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" placeholder="2023/2024" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-control" required>
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('raport.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
