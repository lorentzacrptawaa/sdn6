<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // Halaman publik
public function index()
{
    $siswas = Siswa::orderBy('kelas', 'asc')
                   ->orderBy('nama', 'asc')
                   ->get();

    return view('siswa', compact('siswas'));
}

    // Halaman admin daftar siswa
public function adminIndex()
{
    $siswas = Siswa::orderBy('kelas', 'asc')
                   ->orderBy('nama', 'asc')
                   ->get();

    return view('admin.siswa_admin', compact('siswas'));
}

    // Halaman tambah data (admin)
    public function create()
    {
        return view('siswa_create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|unique:siswas,nis',
            'gender' => 'required|in:L,P',
            'kelas' => 'required|string|max:10',
        ]);

        Siswa::create($request->all());

        return redirect()->route('admin.siswa')->with('success', 'Data siswa berhasil ditambahkan!');
    }
}
