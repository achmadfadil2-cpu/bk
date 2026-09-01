<?php

namespace App\Http\Controllers;

use App\Models\IzinSiswa;
use App\Models\Siswa;
use Illuminate\Http\Request;

class IzinSiswaController extends Controller
{
    public function index()
    {
        $izins = IzinSiswa::with('siswa')->latest()->paginate(10);
        return view('izin-siswa.index', compact('izins'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('kelas')->orderBy('nama')->get();
        $jenisIzin = ['Izin Keluar', 'Izin Pulang', 'Izin UKS', 'Izin Masuk Kelas', 'Izin Kenyamanan Kelas'];
        return view('izin-siswa.create', compact('siswas', 'jenisIzin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'siswa_id' => 'required|exists:siswas,id',
            'jenis_izin' => 'required',
            'alasan' => 'required|string',
            'jam_keluar' => 'nullable|integer|min:1|max:8',
            'jam_pulang' => 'nullable|integer|min:1|max:8',
        ]);

        $validated['status'] = 'Pending';

        IzinSiswa::create($validated);

        return redirect()->route('izin-siswa.index')->with('success', 'Permohonan izin berhasil dikirim!');
    }

    public function show(IzinSiswa $izinSiswa)
    {
        return view('izin-siswa.show', compact('izinSiswa'));
    }

    public function edit(IzinSiswa $izinSiswa)
    {
        $siswas = Siswa::all();
        $jenisIzin = ['Izin Keluar', 'Izin Pulang', 'Izin UKS', 'Izin Masuk Kelas', 'Izin Kenyamanan Kelas'];
        return view('izin-siswa.edit', compact('izinSiswa', 'siswas', 'jenisIzin'));
    }

    public function update(Request $request, IzinSiswa $izinSiswa)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'siswa_id' => 'required|exists:siswas,id',
            'jenis_izin' => 'required',
            'alasan' => 'required|string',
            'jam_keluar' => 'nullable|integer|min:1|max:8',
            'jam_pulang' => 'nullable|integer|min:1|max:8',
            'status' => 'required|in:Pending,Disetujui,Ditolak',
        ]);

        $izinSiswa->update($validated);

        return redirect()->route('izin-siswa.index')->with('success', 'Status izin berhasil diupdate!');
    }

    public function destroy(IzinSiswa $izinSiswa)
    {
        $izinSiswa->delete();
        return redirect()->route('izin-siswa.index')->with('success', 'Data izin berhasil dihapus!');
    }

    public function approve(IzinSiswa $izinSiswa)
    {
        $izinSiswa->update(['status' => 'Disetujui']);
        return redirect()->route('izin-siswa.index')->with('success', 'Izin berhasil disetujui!');
    }

    public function reject(IzinSiswa $izinSiswa)
    {
        $izinSiswa->update(['status' => 'Ditolak']);
        return redirect()->route('izin-siswa.index')->with('success', 'Izin berhasil ditolak!');
    }
}