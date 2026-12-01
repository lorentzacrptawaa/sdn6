<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class PendaftaranController extends Controller
{
    /**
     * Menampilkan semua data
     */
    public function index()
    {
        $data = Pendaftaran::latest()->get();

        return view('pendaftaran.index', compact('data'));
    }

    /**
     * Menampilkan form tambah
     */
    public function create()
    {
        return view('pendaftaran.create');
    }

    /**
     * Menyimpan data
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'                => 'required|string|max:100',
            'nama_orangtua'       => 'required|string|max:100',
            'no_hp'               => 'required|string|max:15',
            'tanggal_lahir'       => 'required|date',
            'jarak_rumah'         => 'required|numeric|min:0',
            'tanggal_pendaftaran' => 'required|date',
        ]);

        Pendaftaran::create([
            'nama'                => $request->nama,
            'nama_orangtua'       => $request->nama_orangtua,
            'no_hp'               => $request->no_hp,
            'tanggal_lahir'       => $request->tanggal_lahir,
            'jarak_rumah'         => $request->jarak_rumah,
            'tanggal_pendaftaran' => $request->tanggal_pendaftaran,
        ]);

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit
     */
    public function edit($id)
    {
        $item = Pendaftaran::findOrFail($id);

        return view('pendaftaran.edit', compact('item'));
    }

    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'                => 'required|string|max:100',
            'nama_orangtua'       => 'required|string|max:100',
            'no_hp'               => 'required|string|max:15',
            'tanggal_lahir'       => 'required|date',
            'jarak_rumah'         => 'required|numeric|min:0',
            'tanggal_pendaftaran' => 'required|date',
        ]);

        $item = Pendaftaran::findOrFail($id);

        $item->update([
            'nama'                => $request->nama,
            'nama_orangtua'       => $request->nama_orangtua,
            'no_hp'               => $request->no_hp,
            'tanggal_lahir'       => $request->tanggal_lahir,
            'jarak_rumah'         => $request->jarak_rumah,
            'tanggal_pendaftaran' => $request->tanggal_pendaftaran,
        ]);

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $item = Pendaftaran::findOrFail($id);

        $item->delete();

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Ranking SAW
     */
    public function ranking()
    {
        $data = Pendaftaran::all();

        if ($data->isEmpty()) {
            return view('pendaftaran.ranking', [
                'ranking' => [],
                'data' => []
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Bobot Kriteria
        |--------------------------------------------------------------------------
        | C1 = Tanggal Lahir
        | C2 = Jarak Rumah
        | C3 = Tanggal Pendaftaran
        */
        $w_tanggal_lahir = 0.3;
        $w_jarak         = 0.4;
        $w_pendaftaran   = 0.3;

        /*
        |--------------------------------------------------------------------------
        | Nilai Acuan
        |--------------------------------------------------------------------------
        */

        // Cost
        $min_jarak = $data->min('jarak_rumah');

        // Benefit
        $max_tanggal_lahir = $data->max('tanggal_lahir');
        $max_pendaftaran   = $data->max('tanggal_pendaftaran');

        $hasil = [];

        foreach ($data as $d) {

            $normal_tanggal_lahir = strtotime($d->tanggal_lahir) / strtotime($max_tanggal_lahir);

            $normal_jarak = $min_jarak / $d->jarak_rumah;

            $normal_pendaftaran = strtotime($d->tanggal_pendaftaran) / strtotime($max_pendaftaran);

            $nilai_akhir =
                ($normal_tanggal_lahir * $w_tanggal_lahir) +
                ($normal_jarak * $w_jarak) +
                ($normal_pendaftaran * $w_pendaftaran);

            $hasil[] = [
                'id'                    => $d->id,
                'nama'                  => $d->nama,
                'nama_orangtua'         => $d->nama_orangtua,
                'no_hp'                 => $d->no_hp,
                'tanggal_lahir'         => $d->tanggal_lahir,
                'jarak_rumah'           => $d->jarak_rumah,
                'tanggal_pendaftaran'   => $d->tanggal_pendaftaran,
                'nilai_akhir'           => round($nilai_akhir, 4),
            ];
        }

        usort($hasil, function ($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        return view('pendaftaran.ranking', [
            'ranking' => $hasil,
            'data' => $data,
        ]);
    }
}