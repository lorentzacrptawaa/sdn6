<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class AdminSiswaController extends Controller
{
    /**
     * Menampilkan daftar siswa
     */
   public function index()
{
    $siswas = Siswa::orderBy('kelas', 'asc')
                   ->orderBy('nama', 'asc')
                   ->get();

    return view('admin.index', compact('siswas'));
}

    /**
     * Menampilkan form tambah siswa
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Menyimpan data siswa
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'nis'    => 'nullable|string|max:255',
            'gender' => 'required|in:L,P',
            'kelas'  => 'required|string|max:255',
        ]);

        $nis = $request->nis;

        if (empty($nis) || Siswa::where('nis', $nis)->exists()) {
            $nis = 'NIS-' . date('YmdHis');
        }

        Siswa::create([
            'nama'   => $request->nama,
            'nis'    => $nis,
            'gender' => $request->gender,
            'kelas'  => $request->kelas,
        ]);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit siswa
     */
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('admin.edit', compact('siswa'));
    }

    /**
     * Mengupdate data siswa
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'nis'    => 'nullable|string|max:255',
            'gender' => 'required|in:L,P',
            'kelas'  => 'required|string|max:255',
        ]);

        $siswa = Siswa::findOrFail($id);

        $nis = $request->nis;

        if (empty($nis)) {
            $nis = $siswa->nis;
        }

        $siswa->update([
            'nama'   => $request->nama,
            'nis'    => $nis,
            'gender' => $request->gender,
            'kelas'  => $request->kelas,
        ]);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Menghapus data siswa
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}