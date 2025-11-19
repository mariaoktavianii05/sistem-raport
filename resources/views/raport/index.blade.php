@extends('layouts.main')

@section('title', 'Daftar Raport')

@section('content')
<div class="container-fluid px-4">
    <h2 class="mb-4">Daftar Raport</h2>

    <a href="{{ route('raport.create') }}" class="btn btn-primary mb-3">Tambah Raport</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Tahun Ajaran</th>
                <th>Semester</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
           @foreach($raports as $index => $r)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ $r->siswa ? $r->siswa->nama : '-' }}</td>
    <td>{{ $r->siswa && $r->siswa->kelas ? $r->siswa->kelas->nama_kelas : '-' }}</td>
    <td>{{ $r->tahun_ajaran }}</td>
    <td>{{ $r->semester }}</td>
    <td>
        <a href="{{ route('raport.cetakPdf', $r->id) }}" class="btn btn-success btn-sm" target="_blank">Cetak PDF</a>
        <form action="{{ route('raport.destroy', $r->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus raport?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
        </tbody>
    </table>
</div>
@endsection
