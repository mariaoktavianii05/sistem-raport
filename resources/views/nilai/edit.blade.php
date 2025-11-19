@extends('layouts.main')

@section('title', 'Edit Data Nilai')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Edit Nilai: {{ $nilai->siswa->nama }}</h2>

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="siswa_id" class="form-label">Siswa</label>
                    <select name="siswa_id" id="siswa_id" class="form-select" required>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" {{ $nilai->siswa_id == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="kelas_id" class="form-label">Kelas</label>
                    <select name="kelas_id" id="kelas_id" class="form-select" required>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ $nilai->kelas_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                    <select name="mapel_id" id="mapel_id" class="form-select" required>
                        @foreach ($mapel as $m)
                            <option value="{{ $m->id }}" {{ $nilai->mapel_id == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="nilai_tugas" class="form-label">Nilai Tugas</label>
                    <input type="number" name="nilai_tugas" id="nilai_tugas" class="form-control" 
                           value="{{ old('nilai_tugas', $nilai->nilai_tugas) }}">
                </div>

                <div class="mb-3">
                    <label for="nilai_uts" class="form-label">Nilai UTS</label>
                    <input type="number" name="nilai_uts" id="nilai_uts" class="form-control" 
                           value="{{ old('nilai_uts', $nilai->nilai_uts) }}">
                </div>

                <div class="mb-3">
                    <label for="nilai_uas" class="form-label">Nilai UAS</label>
                    <input type="number" name="nilai_uas" id="nilai_uas" class="form-control" 
                           value="{{ old('nilai_uas', $nilai->nilai_uas) }}">
                </div>

                <div class="mb-3">
                    <label for="semester" class="form-label">Semester</label>
                    <select name="semester" id="semester" class="form-select" required>
                        <option value="Ganjil" {{ $nilai->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ $nilai->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control" 
                           value="{{ old('tahun_ajaran', $nilai->tahun_ajaran) }}" required>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('nilai.index') }}" class="btn btn-secondary">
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
