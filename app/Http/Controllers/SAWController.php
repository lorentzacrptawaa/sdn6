<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;

class SAWController extends Controller
{
    public function index()
    {
        $data = Pendaftaran::all();

        if ($data->isEmpty()) {
            return view('admin.saw.index', [
                'data' => [],
                'normalisasi' => [],
                'hasil' => [],
                'ranking' => [],
                'warnings' => ['Belum ada data pendaftar.'],
                'sudahDiproses' => false,
            ]);
        }

        // cek apakah sudah ada skor
        $sudahDiproses = $data->every(fn ($d) => !is_null($d->skor_akhir));

        if (!$sudahDiproses) {
            $matrix = $data->map(function ($d) {
                return [
                    'id' => $d->id,
                    'nama' => $d->nama,
                    'tanggal_lahir' => $d->tanggal_lahir,
                    'jarak_rumah' => (float) $d->jarak_rumah,
                    'tanggal_pendaftaran' => $d->tanggal_pendaftaran,
                ];
            })->toArray();

            return view('admin.saw.index', [
                'data' => $matrix,
                'normalisasi' => [],
                'hasil' => [],
                'ranking' => [],
                'warnings' => [],
                'sudahDiproses' => false,
            ]);
        }

        $result = $this->hitungSAW($data);

        return view('admin.saw.index', array_merge($result, [
            'sudahDiproses' => true,
        ]));
    }

    public function proses()
    {
        $data = Pendaftaran::all();

        if ($data->isEmpty()) {
            return redirect()
                ->route('admin.saw.index')
                ->with('error', 'Tidak ada data pendaftar untuk diproses.');
        }

        $result = $this->hitungSAW($data);

        // 🔥 FIX PENTING: ambil ranking dari hasil
        $ranking = $result['ranking'];

        $kuota = 25;

        foreach ($ranking as $index => $r) {
            $pendaftaran = Pendaftaran::find($r['id']);

            if ($pendaftaran) {
                $pendaftaran->skor_akhir = $r['nilai'];
                $pendaftaran->status = $index < $kuota ? 'Diterima' : 'Ditolak';
                $pendaftaran->save();
            }
        }

        return redirect()
            ->route('admin.saw.index')
            ->with('success', 'Perhitungan SAW berhasil diproses.');
    }

    private function hitungSAW($data)
    {
        $warnings = [];
        $matrix = [];

        // acuan usia ideal: tanggal lahir seseorang yang tepat berusia 7 tahun HARI INI
        $today = now()->timestamp;
        $tanggalLahirIdeal = strtotime('-7 years', $today);

        foreach ($data as $d) {
            $tanggalLahir = strtotime($d->tanggal_lahir);
            $tanggalDaftar = strtotime($d->tanggal_pendaftaran);

            // selisih usia terhadap usia ideal 7 tahun (dalam detik, cost: makin kecil makin baik)
            $selisihUsia = $tanggalLahir ? abs($tanggalLahirIdeal - $tanggalLahir) : null;

            $matrix[] = [
                'id' => $d->id,
                'nama' => $d->nama,
                'tanggal_lahir' => $d->tanggal_lahir,
                'jarak_rumah' => (float) $d->jarak_rumah,
                'tanggal_pendaftaran' => $d->tanggal_pendaftaran,
                'tl_timestamp' => $tanggalLahir,
                'tp_timestamp' => $tanggalDaftar,
                'selisih_usia' => $selisihUsia,
            ];

            if (!$tanggalLahir) {
                $warnings[] = "Tanggal lahir {$d->nama} tidak valid.";
            }
            if (!$tanggalDaftar) {
                $warnings[] = "Tanggal pendaftaran {$d->nama} tidak valid.";
            }
            if ($d->jarak_rumah <= 0) {
                $warnings[] = "Jarak rumah {$d->nama} tidak valid.";
            }
        }

        // nilai acuan (cost: nilai minimum jadi acuan terbaik)
        $minSelisihUsia = collect($matrix)->whereNotNull('selisih_usia')->min('selisih_usia');
        $minJarak = collect($matrix)->min('jarak_rumah');
        $minTanggalDaftar = collect($matrix)->min('tp_timestamp');

        // normalisasi
        $normalisasi = [];

        foreach ($matrix as $m) {
            if ($m['selisih_usia'] === null) {
                $rTanggalLahir = 0;
            } elseif ($m['selisih_usia'] == 0) {
                // tepat berusia 7 tahun hari ini = nilai normalisasi terbaik
                $rTanggalLahir = 1;
            } else {
                $rTanggalLahir = round($minSelisihUsia / $m['selisih_usia'], 6);
            }

            $normalisasi[] = [
                'id' => $m['id'],
                'nama' => $m['nama'],
                'r_tanggal_lahir' => $rTanggalLahir,
                'r_jarak' => round($minJarak / $m['jarak_rumah'], 6),
                'r_tanggal_pendaftaran' => round($minTanggalDaftar / $m['tp_timestamp'], 6),
            ];
        }

        // bobot
        $b1 = 0.30; // kedekatan usia ke 7 tahun
        $b2 = 0.40; // jarak rumah
        $b3 = 0.30; // tanggal pendaftaran

        // nilai akhir
        $hasil = [];

        foreach ($normalisasi as $n) {
            $nilai =
                ($n['r_tanggal_lahir'] * $b1) +
                ($n['r_jarak'] * $b2) +
                ($n['r_tanggal_pendaftaran'] * $b3);

            $hasil[] = [
                'id' => $n['id'],
                'nama' => $n['nama'],
                'nilai' => round($nilai, 6),
            ];
        }

        // ranking
        $ranking = $hasil;

        usort($ranking, fn ($a, $b) => $b['nilai'] <=> $a['nilai']);

        $kuota = 25;

        foreach ($ranking as $index => $r) {
            $ranking[$index]['ranking'] = $index + 1;
            $ranking[$index]['status'] = $index < $kuota ? 'Diterima' : 'Ditolak';
        }

        return [
            'data' => $matrix,
            'normalisasi' => $normalisasi,
            'hasil' => $hasil,
            'ranking' => $ranking,
            'warnings' => array_unique($warnings),
        ];
    }
}