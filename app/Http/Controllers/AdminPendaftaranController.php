<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class AdminPendaftaranController extends Controller
{
    /**
     * Menampilkan daftar semua pendaftar
     */
    public function index()
    {
        $pendaftaran = Pendaftaran::latest()->paginate(10);
        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    /**
     * Menampilkan detail satu pendaftar
     */
    public function show($id)
    {
        $data = Pendaftaran::findOrFail($id);
        return view('admin.pendaftaran.show', compact('data'));
    }

    /**
     * Hapus data pendaftar
     */
    public function destroy($id)
    {
        $data = Pendaftaran::findOrFail($id);
        $data->delete();

        return redirect()->route('admin.pendaftaran.index')
                         ->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
