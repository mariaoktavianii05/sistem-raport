@extends('layouts.main')

@section('title', 'Edit Kelas')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Edit Kelas</h2>

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Kelas</label>
                    <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Wali Kelas</label>
                    <select name="wali_id" class="form-select">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ $kelas->wali_id == $g->id ? 'selected' : '' }}>
                                {{ $g->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
