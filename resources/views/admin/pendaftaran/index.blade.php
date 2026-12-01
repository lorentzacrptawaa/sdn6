@extends('layouts.admin')

@section('title', 'Data Pendaftaran - Admin')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold text-center mb-4">
        📋 Daftar Pendaftaran Siswa Baru
    </h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('admin.pendaftaran.seleksi') }}"
           class="btn btn-success"
           onclick="return confirm('Yakin ingin memproses seleksi SAW?')">
            🏆 Proses Seleksi SAW
        </a>
    </div>

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle text-center">

            <thead class="table-danger">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Nama Orang Tua</th>
                    <th>No. HP</th>
                    <th>Tanggal Lahir</th>
                    <th>Jarak Rumah</th>
                    <th>Tanggal Pendaftaran</th>
                    <th>Skor Akhir</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pendaftaran as $key => $item)

                    <tr>

                        <td>{{ $pendaftaran->firstItem() + $key }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->nama_orangtua }}</td>

                        <td>{{ $item->no_hp }}</td>

                        <td>{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>

                        <td>{{ $item->jarak_rumah }} Km</td>

                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pendaftaran)->format('d-m-Y') }}</td>

                        <td>
                            {{ $item->skor_akhir ?? '-' }}
                        </td>

                        <td>
                            @if($item->status == 'Diterima')
                                <span class="badge bg-success">
                                    Diterima
                                </span>

                            @elseif($item->status == 'Ditolak')
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>

                            @else
                                <span class="badge bg-warning text-dark">
                                    Belum Diproses
                                </span>
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('admin.pendaftaran.show', $item->id) }}"
                               class="btn btn-sm btn-primary">
                                Detail
                            </a>

                            <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10">
                            Belum ada data pendaftaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $pendaftaran->links() }}
    </div>

</div>

@endsection