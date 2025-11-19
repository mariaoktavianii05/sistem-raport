@extends('layouts.main')

@section('title', 'Edit Mapel')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Edit Mata Pelajaran</h2>

    <div class="card p-4 shadow-sm rounded-3">
        <form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Mapel</label>
                <input type="text" name="nama_mapel" value="{{ $mapel->nama_mapel }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Mapel</label>
                <input type="text" name="kode_mapel" value="{{ $mapel->kode_mapel }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Guru Pengampu</label>
                <select name="guru_id" class="form-control">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ $mapel->guru_id == $g->id ? 'selected' : '' }}>
                            {{ $g->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
