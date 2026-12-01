<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Guru;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter dari request
        $kelasFilter = $request->input('kelas');
        $guruFilter = $request->input('guru');

        // Ambil semua kelas unik dari jadwal
        $kelasList = Jadwal::select('kelas')->distinct()->pluck('kelas');

        // Ambil semua guru
        $gurus = Guru::all();

        // Query jadwal
        $query = Jadwal::with('guru');

        if ($kelasFilter) {
            $query->where('kelas', $kelasFilter);
        }

        if ($guruFilter) {
            $query->where('guru_id', $guruFilter);
        }

        $jadwals = $query->get();

        return view('jadwal', compact('kelasList', 'gurus', 'jadwals'));
    }
}
