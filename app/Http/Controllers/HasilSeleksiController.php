<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class HasilSeleksiController extends Controller
{
    /**
     * Tampilkan form cek status kelulusan.
     */
    public function index()
    {
        return view('hasilseleksi');
    }

    /**
     * Proses pengecekan status berdasarkan nomor HP + nama.
     */
    public function cek(Request $request)
    {
        $request->validate([
            'no_hp' => 'required',
            'nama'  => 'required|string',
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'nama.required'  => 'Nama siswa wajib diisi.',
        ]);

        $pendaftaran = Pendaftaran::where('no_hp', trim($request->no_hp))
            ->where('nama', 'like', trim($request->nama))
            ->first();

        if (!$pendaftaran) {
            return back()
                ->with('gagal', 'Data tidak ditemukan. Periksa kembali nomor HP dan nama yang dimasukkan.')
                ->withInput();
        }

        if (is_null($pendaftaran->status)) {
            return back()
                ->with('belum', 'Hasil seleksi untuk pendaftar ini belum diumumkan. Silakan cek kembali nanti.')
                ->withInput();
        }

        return view('hasilseleksi', compact('pendaftaran'));
    }
}