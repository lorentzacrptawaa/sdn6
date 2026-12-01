@extends('layouts.app')

@section('title', 'Tambah Data Siswa - SD Negeri')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Tambah Data Siswa</h2>

    <form action="{{ route('siswa.store') }}" method="POST" class="mx-auto" style="max-width: 600px;">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Siswa</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIS</label>
            <input type="text" name="nis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('siswa') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
