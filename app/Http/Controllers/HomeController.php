<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Galery;
use App\Models\Berita;
use App\Models\Pendaftaran;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahSiswaLaki = Siswa::where('gender', 'L')->count();
        $jumlahSiswaPerempuan = Siswa::where('gender', 'P')->count();
        $jumlahGuru = Guru::count();
        $galeries = Galery::latest()->get();

        $beritaUtama = Berita::where('status', 'publish')
            ->latest('tanggal')
            ->first();

        $beritaLain = Berita::where('status', 'publish')
            ->latest('tanggal')
            ->skip(1)
            ->take(5)
            ->get();

        // Banner "hasil seleksi diumumkan" tampil begitu ada pendaftar yang sudah diproses SAW
        $sudahAdaPengumuman = Pendaftaran::whereNotNull('status')->exists();

        return view('home', compact(
            'jumlahSiswaLaki',
            'jumlahSiswaPerempuan',
            'jumlahGuru',
            'galeries',
            'beritaUtama',
            'beritaLain',
            'sudahAdaPengumuman'
        ));
    }
}