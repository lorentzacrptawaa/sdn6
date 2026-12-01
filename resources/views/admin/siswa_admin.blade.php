@extends('layouts.admin')

@section('title','Admin - Data Siswa')

@section('content')

<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold">Manajemen Data Siswa</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3 align-items-center">
        <h5>Daftar Siswa</h5>
        <a href="{{ route('admin.siswa.create') }}" 
           class="btn fw-semibold px-3 py-2"
           style="background-color: #dc3545; color: #fff; border: none;">
            + Tambah Siswa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle shadow-sm">
            <thead style="background-color: #dc3545; color: white;"> <!-- Header tabel merah -->
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Gender</th>
                    <th>Kelas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswas as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->nis }}</td>
                        <td>{{ $siswa->gender }}</td>
                        <td>{{ $siswa->kelas }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">Belum ada data siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
