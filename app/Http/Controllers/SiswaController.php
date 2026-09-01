<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Simandupa\Classroom as SimandupaClass;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::latest()->paginate(15);
        
        // Ambil daftar kelas unik untuk filter
        $kelasList = Siswa::distinct()->pluck('kelas')->sort()->values();
        
        return view('siswas.index', compact('siswas', 'kelasList'));
    }

    public function create()
    {
        // Ambil kelas dari Simandupa untuk dropdown
        $kelasSimandupa = SimandupaClass::orderBy('class_name')->get();
        return view('siswas.create', compact('kelasSimandupa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'nullable|string|max:50',
            'nis' => 'nullable|unique:siswas,nis',
            'nisn' => 'nullable|string|max:50',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string',
            'jurusan' => 'nullable|string',
            'gender' => 'nullable|in:L,P',
            'birth_place' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'religion' => 'nullable|string',
            'entry_year' => 'nullable|integer|min:1900|max:2100',
            'alamat' => 'nullable|string',
            'no_hp_ortu' => 'nullable|string',
            'parent_name' => 'nullable|string',
            'parent_email' => 'nullable|email',
            'parent_relation' => 'nullable|in:ayah,ibu,wali',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswas.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function show(Siswa $siswa)
    {
        $layanan = $siswa->layananBks()->latest()->get();
        $izin = $siswa->izinSiswas()->latest()->get();
        $absensi = $siswa->absensis()->latest()->take(10)->get();
        return view('siswas.show', compact('siswa', 'layanan', 'izin', 'absensi'));
    }

    public function edit(Siswa $siswa)
    {
        $kelasSimandupa = SimandupaClass::orderBy('class_name')->get();
        return view('siswas.edit', compact('siswa', 'kelasSimandupa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'student_id' => 'nullable|string|max:50',
            'nis' => 'nullable|unique:siswas,nis,' . $siswa->id,
            'nisn' => 'nullable|string|max:50',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string',
            'jurusan' => 'nullable|string',
            'gender' => 'nullable|in:L,P',
            'birth_place' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'religion' => 'nullable|string',
            'entry_year' => 'nullable|integer|min:1900|max:2100',
            'alamat' => 'nullable|string',
            'no_hp_ortu' => 'nullable|string',
            'parent_name' => 'nullable|string',
            'parent_email' => 'nullable|email',
            'parent_relation' => 'nullable|in:ayah,ibu,wali',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswas.index')->with('success', 'Data siswa berhasil diupdate!');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswas.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}