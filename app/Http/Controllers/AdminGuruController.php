<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGuruController extends Controller
{
    // DAFTAR DATA GURU
    public function index()
    {
        $gurus = Guru::all();

        return view('admin.guru', compact('gurus'));
    }

    // TAMBAH DATA GURU
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'nip'    => 'required|string|max:30|unique:gurus,nip',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')
                ->store('images/guru', 'public');
        }

        Guru::create([
            'nama'   => $request->nama,
            'nip'    => $request->nip,
            'gambar' => $path,
        ]);

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    // HALAMAN EDIT
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);

        return view('admin.guru_edit', compact('guru'));
    }

    // UPDATE DATA GURU
    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama'   => 'required|string|max:100',
            'nip'    => 'required|string|max:30|unique:gurus,nip,' . $id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ganti foto jika ada foto baru
        if ($request->hasFile('gambar')) {

            // Hapus foto lama
            if (
                $guru->gambar &&
                Storage::disk('public')->exists($guru->gambar)
            ) {
                Storage::disk('public')->delete($guru->gambar);
            }

            // Simpan foto baru
            $path = $request->file('gambar')
                ->store('images/guru', 'public');

            $guru->gambar = $path;
        }

        $guru->nama = $request->nama;
        $guru->nip = $request->nip;
        $guru->save();

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // HAPUS DATA GURU
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);

        // Hapus foto jika ada
        if (
            $guru->gambar &&
            Storage::disk('public')->exists($guru->gambar)
        ) {
            Storage::disk('public')->delete($guru->gambar);
        }

        $guru->delete();

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
