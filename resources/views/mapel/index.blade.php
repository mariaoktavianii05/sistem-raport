@extends('layouts.main')

@section('title', 'Data Mapel')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Data Mata Pelajaran</h2>

    <a href="{{ route('mapel.create') }}" class="btn btn-primary mb-3">
        + Tambah Mapel
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Mapel</th>
                        <th>Kode</th>
                        <th>Guru Pengampu</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mapels as $index => $m)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $m->nama_mapel }}</td>
                        <td>{{ $m->kode_mapel }}</td>
                        <td>{{ $m->guru->nama ?? '-' }}</td>
                        <td>
                            <a href="{{ route('mapel.edit', $m->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <form action="{{ route('mapel.destroy', $m->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada data mapel
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
