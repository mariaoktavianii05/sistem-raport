@extends('layouts.main')

@section('title', 'Data Tahun Ajaran')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Data Tahun Ajaran</h2>

    <!-- Tombol Tambah -->
    <a href="{{ route('tahun-ajaran.create') }}" class="btn btn-primary mb-3 shadow-sm">
        + Tambah Tahun Ajaran
    </a>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Tahun Ajaran -->
    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Tahun Ajaran</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tahunAjaran as $i => $t)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $t->tahun }}</td>
                        <td>
                            @if($t->status === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <!-- Edit -->
                            <a href="{{ route('tahun-ajaran.edit', $t->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <!-- Hapus -->
                            <form action="{{ route('tahun-ajaran.destroy', $t->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data tahun ajaran?')">
                                    Hapus
                                </button>
                            </form>

                            <!-- Aktifkan -->
                            @if($t->status !== 'aktif')
                            <form action="{{ route('tahun-ajaran.aktif', $t->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm"
                                    onclick="return confirm('Jadikan aktif?')">
                                    Aktifkan
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data tahun ajaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
