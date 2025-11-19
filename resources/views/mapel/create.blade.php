@extends('layouts.main')

@section('title', 'Tambah Mapel')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Tambah Mata Pelajaran</h2>

    <div class="card p-4 shadow-sm rounded-3">
        <form action="{{ route('mapel.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Mapel</label>
                <input type="text" name="nama_mapel" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Mapel</label>
                <input type="text" name="kode_mapel" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Guru Pengampu</label>
                <select name="guru_id" class="form-control">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}">{{ $g->nama }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
