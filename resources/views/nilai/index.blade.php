@extends('layouts.main')

@section('title', 'Data Nilai')

@section('content')
<div class="container-fluid px-4">

    <h2 class="mb-4">Data Nilai</h2>

    <a href="{{ route('nilai.create') }}" class="btn btn-primary mb-3 shadow-sm">
        + Tambah Nilai
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Semester</th>
                        <th>Ajaran</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($nilai as $n)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $n->siswa->nama ?? '-' }}</td>
                        <td>{{ $n->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $n->mapel->nama_mapel ?? '-' }}</td>

                        <td>{{ $n->nilai_tugas }}</td>
                        <td>{{ $n->nilai_uts }}</td>
                        <td>{{ $n->nilai_uas }}</td>

                        <td>
                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                                {{ $n->semester }}
                            </span>
                        </td>

                        <td>{{ $n->tahun_ajaran }}</td>

                        <td>
                            <a href="{{ route('nilai.edit', $n->id) }}" 
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <form action="{{ route('nilai.destroy', $n->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                 onclick="return confirm('Hapus data ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-3">
                            Belum ada data nilai
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
