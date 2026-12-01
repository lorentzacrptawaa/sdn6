<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galery;

class AdminGaleryController extends Controller
{
    // Menampilkan semua data galeri
    public function index()
    {
        $galeries = Galery::latest()->get();
        return view('admin.galery.index', compact('galeries'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('admin.galery.create');
    }

    // Menyimpan data baru
public function store(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $namaGambar = time() . '.' . $request->gambar->extension();

    $request->gambar->move(public_path('uploads/galery'), $namaGambar);

    Galery::create([
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'gambar' => $namaGambar,
    ]);

    return redirect()->route('admin.galery.index')
                     ->with('success', 'Galeri berhasil ditambahkan.');
}

    // Menampilkan form edit
    public function edit($id)
    {
        $galery = Galery::findOrFail($id);
        return view('admin.galery.edit', compact('galery'));
    }

    // Mengupdate data
public function update(Request $request, $id)
{
    $galery = Galery::findOrFail($id);

    $request->validate([
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('gambar')) {

        if ($galery->gambar && file_exists(public_path('uploads/galery/' . $galery->gambar))) {
            unlink(public_path('uploads/galery/' . $galery->gambar));
        }

        $namaGambar = time() . '.' . $request->gambar->extension();

        $request->gambar->move(public_path('uploads/galery'), $namaGambar);

        $galery->gambar = $namaGambar;
    }

    $galery->judul = $request->judul;
    $galery->deskripsi = $request->deskripsi;
    $galery->save();

    return redirect()->route('admin.galery.index')
                     ->with('success', 'Galeri berhasil diperbarui.');
}

    // Menghapus data
public function destroy($id)
{
    $galery = Galery::findOrFail($id);

    if ($galery->gambar && file_exists(public_path('uploads/galery/' . $galery->gambar))) {
        unlink(public_path('uploads/galery/' . $galery->gambar));
    }

    $galery->delete();

    return redirect()->route('admin.galery.index')
                     ->with('success', 'Galeri berhasil dihapus.');
}
}