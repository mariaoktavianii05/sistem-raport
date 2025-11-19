@extends('layouts.main')

@section('title', 'Data Siswa')

@section('content')
<div class="container-fluid px-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Data Siswa</h2>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            + Tambah Siswa
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Kelas -->
    <div class="card shadow-sm rounded-3 mb-3">
        <div class="card-body">
            <form action="{{ route('siswa.index') }}" method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="fw-semibold">Filter Berdasarkan Kelas</label>
                    <select name="kelas_id" class="form-select">
                        <option value="">-- Semua Kelas --</option>
                        @foreach($kelas as $k)
                        <option value="{{ $k->id }}"
                            {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>

            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card shadow-sm rounded-3">
        <div class="card-body p-3">

            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Kelas</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($siswa as $i => $s)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->email ?? '-' }}</td>
                        <td>{{ $s->no_hp ?? '-' }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>

                        <td class="d-flex gap-1">
                            <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('siswa.destroy', $s->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data siswa ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Tidak ada data siswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
