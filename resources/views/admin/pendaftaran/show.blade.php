@extends('layouts.admin')

@section('title', 'Detail Pendaftaran - Admin')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold text-center mb-4">
        📄 Detail Pendaftaran Siswa
    </h2>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Data Pendaftar</h5>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">Nama</th>
                    <td>{{ $data->nama }}</td>
                </tr>

                <tr>
                    <th>Nama Orang Tua</th>
                    <td>{{ $data->nama_orangtua }}</td>
                </tr>

                <tr>
                    <th>No. HP</th>
                    <td>{{ $data->no_hp }}</td>
                </tr>

                <tr>
                    <th>Tanggal Lahir</th>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_lahir)->format('d F Y') }}</td>
                </tr>

                <tr>
                    <th>Jarak Rumah</th>
                    <td>{{ $data->jarak_rumah }} Km</td>
                </tr>

                <tr>
                    <th>Tanggal Pendaftaran</th>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_pendaftaran)->format('d F Y') }}</td>
                </tr>

            </table>

        </div>

    </div>

    <div class="mt-4">

        <a href="{{ route('admin.pendaftaran.index') }}"
           class="btn btn-secondary">
            ← Kembali
        </a>

        <form action="{{ route('admin.pendaftaran.destroy', $data->id) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm('Yakin hapus data ini?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                🗑 Hapus
            </button>

        </form>

    </div>

</div>
@endsection