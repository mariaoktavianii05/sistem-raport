@extends('layouts.main')

@section('title', 'Edit Data Guru')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Edit Data Guru</h2>

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <form action="{{ route('guru.update', $guru->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Guru</label>
                    <input type="text" name="nama" id="nama" class="form-control" 
                           value="{{ old('nama', $guru->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label for="nip" class="form-label">NIP</label>
                    <input type="text" name="nip" id="nip" class="form-control" 
                           value="{{ old('nip', $guru->nip) }}">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="{{ old('email', $guru->email) }}">
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label">No HP</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control" 
                           value="{{ old('no_hp', $guru->no_hp) }}">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
