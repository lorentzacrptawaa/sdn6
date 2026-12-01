<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminBeritaController extends Controller
{
        public function index()
    {
        $beritas = Berita::orderBy('tanggal', 'desc')->get();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'judul'   => 'required|max:255',
        'isi'     => 'required',
        'tanggal' => 'required|date',
        'gambar'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'  => 'required|in:publish,draft',
    ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

        $gambar = time() . '.' . $request->gambar->extension();

        $request->gambar->move(
            public_path('uploads/berita'),
            $gambar
        );
    }

        Berita::create([
        'judul'   => $request->judul,
        'isi'     => $request->isi,
        'gambar'  => $gambar,
        'tanggal' => $request->tanggal,
        'status'  => $request->status,
    ]);

    return redirect()
        ->route('admin.berita.index')
        ->with('success', 'Berita berhasil ditambahkan.');
}


public function edit(Berita $berita)
{

    return view('admin.berita.edit', compact('berita'));

}

public function update(Request $request, Berita $berita)
{
    $request->validate([
        'judul'   => 'required|max:255',
        'isi'     => 'required',
        'tanggal' => 'required|date',
        'gambar'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status'  => 'required|in:publish,draft',
    ]);

    $gambar = $berita->gambar;

    if ($request->hasFile('gambar')) {

        if ($berita->gambar &&
    File::exists(public_path('uploads/berita/'.$berita->gambar))
    ) {
    File::delete(public_path('uploads/berita/'.$berita->gambar));
    }

        $gambar = time() . '.' . $request->gambar->extension();

        $request->gambar->move(
            public_path('uploads/berita'),
            $gambar
        );
    }

    $berita->update([
        'judul'   => $request->judul,
        'isi'     => $request->isi,
        'gambar'  => $gambar,
        'tanggal' => $request->tanggal,
        'status'  => $request->status,
    ]);

    return redirect()
        ->route('admin.berita.index')
        ->with('success', 'Berita berhasil diperbarui.');
}

public function destroy(Berita $berita)
{
    if ($berita->gambar &&
        File::exists(public_path('uploads/berita/'.$berita->gambar))) {

        File::delete(public_path('uploads/berita/'.$berita->gambar));
    }

    $berita->delete();

    return redirect()
        ->route('admin.berita.index')
        ->with('success', 'Berita berhasil dihapus.');
}

public function show(Berita $berita)
{
    //
}

}