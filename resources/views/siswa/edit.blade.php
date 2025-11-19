@extends('layouts.main')

@section('title', 'Edit Siswa')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Edit Siswa</h2>

    <div class="card shadow-sm rounded-3">
        <div class="card-body">

            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Siswa</label>
                    <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control" value="{{ $siswa->nis }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email (Opsional)</label>
                    <input type="email" name="email" class="form-control" value="{{ $siswa->email }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP (Opsional)</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ $siswa->no_hp }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <select name="kelas_id" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>

            </form>

        </div>
    </div>
</div>
@endsection
