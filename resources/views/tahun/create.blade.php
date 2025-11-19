@extends('layouts.main')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Tambah Tahun Ajaran</h2>

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <form action="{{ route('tahun-ajaran.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="tahun" class="form-label">Tahun Ajaran</label>
                    <input type="text" name="tahun" id="tahun" 
                           class="form-control @error('tahun') is-invalid @enderror" 
                           value="{{ old('tahun') }}" placeholder="Contoh: 2025/2026">
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
