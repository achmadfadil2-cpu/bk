<?php

namespace App\Http\Controllers;

use App\Models\BukuTamuOrtu;
use App\Models\Siswa;
use Illuminate\Http\Request;

class BukuTamuOrtuController extends Controller
{
    public function index()
    {
        $bukuTamu = BukuTamuOrtu::with('siswa')->latest()->paginate(10);
        return view('buku-tamu-ortu.index', compact('bukuTamu'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('kelas')->orderBy('nama')->get();
        return view('buku-tamu-ortu.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_ortu' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'nullable|string',
            'siswa_id' => 'required|exists:siswas,id',
            'keperluan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        BukuTamuOrtu::create($validated);

        return redirect()->route('buku-tamu-ortu.index')->with('success', 'Buku tamu berhasil ditambahkan!');
    }

    public function show(BukuTamuOrtu $bukuTamuOrtu)
    {
        return view('buku-tamu-ortu.show', compact('bukuTamuOrtu'));
    }

    public function edit(BukuTamuOrtu $bukuTamuOrtu)
    {
        $siswas = Siswa::all();
        return view('buku-tamu-ortu.edit', compact('bukuTamuOrtu', 'siswas'));
    }

    public function update(Request $request, BukuTamuOrtu $bukuTamuOrtu)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_ortu' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'nullable|string',
            'siswa_id' => 'required|exists:siswas,id',
            'keperluan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $bukuTamuOrtu->update($validated);

        return redirect()->route('buku-tamu-ortu.index')->with('success', 'Buku tamu berhasil diupdate!');
    }

    public function destroy(BukuTamuOrtu $bukuTamuOrtu)
    {
        $bukuTamuOrtu->delete();
        return redirect()->route('buku-tamu-ortu.index')->with('success', 'Buku tamu berhasil dihapus!');
    }
}