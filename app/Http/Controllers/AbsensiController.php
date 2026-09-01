<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with('siswa')->latest()->paginate(10);
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('kelas')->orderBy('nama')->get();
        $keterangans = ['Hadir', 'Sakit', 'Izin', 'Alpha', 'Terlambat'];
        return view('absensi.create', compact('siswas', 'keterangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'siswa_id' => 'required|exists:siswas,id',
            'keterangan' => 'required|in:Hadir,Sakit,Izin,Alpha,Terlambat',
            'keterangan_lain' => 'nullable|string',
        ]);

        Absensi::create($validated);

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil ditambahkan!');
    }

    public function show(Absensi $absensi)
    {
        return view('absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        $siswas = Siswa::all();
        $keterangans = ['Hadir', 'Sakit', 'Izin', 'Alpha', 'Terlambat'];
        return view('absensi.edit', compact('absensi', 'siswas', 'keterangans'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'siswa_id' => 'required|exists:siswas,id',
            'keterangan' => 'required|in:Hadir,Sakit,Izin,Alpha,Terlambat',
            'keterangan_lain' => 'nullable|string',
        ]);

        $absensi->update($validated);

        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil diupdate!');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Data absensi berhasil dihapus!');
    }
}