@extends('layouts.app')

@section('title','Ranking SAW - SD Negeri')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-4 text-center text-danger">
        <i class="bi bi-bar-chart-fill me-2"></i>
        Hasil Perhitungan SAW (Simple Additive Weighting)
    </h2>

    @if(count($ranking) == 0)

        <div class="alert alert-warning text-center">
            Belum ada data pendaftar untuk dihitung.
        </div>

    @else

    <!-- Ranking -->
    <div class="card shadow-lg mb-5">

        <div class="card-header bg-danger text-white text-center fw-bold">
            Ranking Akhir SAW
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped text-center">

                <thead class="table-danger">

                    <tr>
                        <th>Ranking</th>
                        <th>Nama</th>
                        <th>Nama Orang Tua</th>
                        <th>Nilai Akhir</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($ranking as $i => $r)

                    <tr>

                        <td>{{ $i + 1 }}</td>

                        <td>{{ $r['nama'] }}</td>

                        <td>{{ $r['nama_orangtua'] }}</td>

                        <td>{{ number_format($r['nilai_akhir'],4) }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <!-- Detail Data -->

    <div class="card shadow-lg">

        <div class="card-header bg-dark text-white text-center fw-bold">
            Detail Data Perhitungan SAW
        </div>

        <div class="card-body">

            <table class="table table-bordered text-center">

                <thead class="table-secondary">

                    <tr>
                        <th>Nama</th>
                        <th>Tanggal Lahir (C1)</th>
                        <th>Jarak Rumah (C2)</th>
                        <th>Tanggal Pendaftaran (C3)</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($ranking as $r)

                    <tr>

                        <td>{{ $r['nama'] }}</td>

                        <td>{{ \Carbon\Carbon::parse($r['tanggal_lahir'])->format('d-m-Y') }}</td>

                        <td>{{ $r['jarak_rumah'] }} Km</td>

                        <td>{{ \Carbon\Carbon::parse($r['tanggal_pendaftaran'])->format('d-m-Y') }}</td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    @endif

</div>

@endsection