<?php

namespace App\Http\Controllers;

use App\Models\LayananBK;
use App\Models\Siswa;
use Illuminate\Http\Request;

class LayananBKController extends Controller
{
    public function index()
{
    $layanan = LayananBK::with('siswa')->latest()->paginate(15);
    
    // Ambil daftar kelas unik untuk filter
    $daftarKelas = \App\Models\Siswa::distinct()
        ->pluck('kelas')
        ->sort()
        ->values();
    
    return view('layanan-bk.index', compact('layanan', 'daftarKelas'));
}

  public function create(Request $request)
{
    $daftarKelas = \App\Models\Siswa::distinct()
        ->pluck('kelas')
        ->sort()
        ->values();
    
    $siswas = collect();
    $kelasTerpilih = $request->get('kelas');
    
    if ($kelasTerpilih) {
        $siswas = \App\Models\Siswa::where('kelas', $kelasTerpilih)
            ->orderBy('nama')
            ->get(['id', 'nis', 'nama', 'student_id']);
    }
    
    $jenisLayanan = [
        'Informasi', 'Orientasi', 'Penempatan & Penyaluran',
        'Penguasaan Konten', 'Konseling Individu', 'Bimbingan Kelompok',
        'Konseling Kelompok', 'Konsultasi', 'Mediasi', 'Layanan Pribadi'
    ];
    $bidangBimbingan = ['Pribadi', 'Sosial', 'Belajar', 'Karir'];
    
    return view('layanan-bk.create', compact(
        'daftarKelas', 'siswas', 'kelasTerpilih', 
        'jenisLayanan', 'bidangBimbingan'
    ));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'siswa_id' => 'required|exists:siswas,id',
            'jenis_layanan' => 'required',
            'bidang_bimbingan' => 'nullable',
            'keterangan' => 'nullable',
            'tindak_lanjut' => 'nullable',
        ]);

        LayananBK::create($validated);

        return redirect()->route('layanan-bk.index')->with('success', 'Layanan BK berhasil ditambahkan!');
    }

    public function show(LayananBK $layananBk)
    {
        return view('layanan-bk.show', compact('layananBk'));
    }

    public function edit(LayananBK $layananBk)
    {
        $siswas = Siswa::all();
        $jenisLayanan = [
            'Informasi', 'Orientasi', 'Penempatan & Penyaluran',
            'Penguasaan Konten', 'Konseling Individu', 'Bimbingan Kelompok',
            'Konseling Kelompok', 'Konsultasi', 'Mediasi', 'Layanan Pribadi'
        ];
        $bidangBimbingan = ['Pribadi', 'Sosial', 'Belajar', 'Karir'];
        return view('layanan-bk.edit', compact('layananBk', 'siswas', 'jenisLayanan', 'bidangBimbingan'));
    }

    public function update(Request $request, LayananBK $layananBk)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'siswa_id' => 'required|exists:siswas,id',
            'jenis_layanan' => 'required',
            'bidang_bimbingan' => 'nullable',
            'keterangan' => 'nullable',
            'tindak_lanjut' => 'nullable',
        ]);

        $layananBk->update($validated);

        return redirect()->route('layanan-bk.index')->with('success', 'Layanan BK berhasil diupdate!');
    }

    public function destroy(LayananBK $layananBk)
    {
        $layananBk->delete();
        return redirect()->route('layanan-bk.index')->with('success', 'Layanan BK berhasil dihapus!');
    }
}