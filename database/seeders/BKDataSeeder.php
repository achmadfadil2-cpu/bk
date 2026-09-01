<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\LayananBK;
use App\Models\BukuTamuOrtu;
use App\Models\IzinSiswa;
use App\Models\Absensi;
use Illuminate\Database\Seeder;

class BKDataSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Hapus data lama dulu (opsional)
        // Absensi::truncate();
        // IzinSiswa::truncate();
        // BukuTamuOrtu::truncate();
        // LayananBK::truncate();
        // Siswa::truncate();

        $kelas = ['X-A', 'X-B', 'XI-A', 'XI-B', 'XII-A', 'XII-B'];
        
        for ($i = 1; $i <= 30; $i++) {
            // ✅ Gunakan updateOrCreate agar tidak duplicate
            Siswa::updateOrCreate(
                ['nis' => '2024' . str_pad($i, 4, '0', STR_PAD_LEFT)], // Cek berdasarkan NIS
                [
                    'nama' => 'Siswa ' . $i,
                    'kelas' => $kelas[array_rand($kelas)],
                    'jurusan' => 'IPA',
                    'alamat' => 'Jl. Contoh No. ' . $i,
                    'no_hp_ortu' => '081234567' . str_pad($i, 2, '0', STR_PAD_LEFT),
                ]
            );
        }

        $jenisLayanan = ['Informasi', 'Konseling Individu', 'Bimbingan Kelompok', 'Orientasi'];
        $bidangBimbingan = ['Pribadi', 'Sosial', 'Belajar', 'Karir'];
        
        for ($i = 1; $i <= 20; $i++) {
            LayananBK::create([
                'tanggal' => now()->subDays(rand(0, 30)),
                'siswa_id' => rand(1, 30),
                'jenis_layanan' => $jenisLayanan[array_rand($jenisLayanan)],
                'bidang_bimbingan' => $bidangBimbingan[array_rand($bidangBimbingan)],
                'keterangan' => 'Keterangan layanan ke-' . $i,
                'tindak_lanjut' => 'Tindak lanjut untuk layanan ke-' . $i,
            ]);
        }

        $jenisIzin = ['Izin Keluar', 'Izin Pulang', 'Izin UKS'];
        for ($i = 1; $i <= 10; $i++) {
            IzinSiswa::create([
                'tanggal' => now()->subDays(rand(0, 15)),
                'siswa_id' => rand(1, 30),
                'jenis_izin' => $jenisIzin[array_rand($jenisIzin)],
                'alasan' => 'Alasan izin ke-' . $i,
                'jam_keluar' => rand(1, 6),
                'jam_pulang' => rand(4, 8),
                'status' => ['Pending', 'Disetujui', 'Ditolak'][array_rand(['Pending', 'Disetujui', 'Ditolak'])],
            ]);
        }

        $this->command->info('✅ Data dummy berhasil ditambahkan!');
    }
}