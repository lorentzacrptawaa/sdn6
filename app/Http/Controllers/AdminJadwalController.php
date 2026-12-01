<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Guru;
use Illuminate\Http\Request;

class AdminJadwalController extends Controller
{
    public function index()
    {
        $jadwals = Jadwal::with('guru')->orderBy('jam')->get();
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $gurus = Guru::all();
        return view('admin.jadwal.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jam' => 'required|string',
            'kelas' => 'required|string',
            'guru_id' => 'nullable|exists:gurus,id',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $gurus = Guru::all();
        return view('admin.jadwal.edit', compact('jadwal', 'gurus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jam' => 'required|string',
            'kelas' => 'required|string',
            'guru_id' => 'nullable|exists:gurus,id',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($request->all());

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}
