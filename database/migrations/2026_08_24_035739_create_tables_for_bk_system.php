<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Siswa
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('nama');
            $table->string('kelas'); // Format: X-A, XI-B, XII-C
            $table->string('jurusan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp_ortu')->nullable();
            $table->timestamps();
        });

        // Tabel Layanan BK
        Schema::create('layanan_bks', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->enum('jenis_layanan', [
                'Informasi',
                'Orientasi',
                'Penempatan & Penyaluran',
                'Penguasaan Konten',
                'Konseling Individu',
                'Bimbingan Kelompok',
                'Konseling Kelompok',
                'Konsultasi',
                'Mediasi',
                'Layanan Pribadi'
            ]);
            $table->enum('bidang_bimbingan', ['Pribadi', 'Sosial', 'Belajar', 'Karir'])->nullable();
            $table->text('keterangan')->nullable();
            $table->text('tindak_lanjut')->nullable();
            $table->timestamps();
        });

        // Tabel Buku Tamu Orang Tua
        Schema::create('buku_tamu_ortus', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama_ortu');
            $table->text('alamat');
            $table->string('no_hp')->nullable();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->string('keperluan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Tabel Izin Siswa
        Schema::create('izin_siswas', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->enum('jenis_izin', [
                'Izin Keluar',
                'Izin Pulang',
                'Izin UKS',
                'Izin Masuk Kelas',
                'Izin Kenyamanan Kelas'
            ]);
            $table->text('alasan');
            $table->integer('jam_keluar')->nullable(); // 1-8
            $table->integer('jam_pulang')->nullable(); // 2-8
            $table->enum('status', ['Pending', 'Disetujui', 'Ditolak'])->default('Pending');
            $table->timestamps();
        });

        // Tabel Absensi
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->enum('keterangan', ['Hadir', 'Sakit', 'Izin', 'Alpha', 'Terlambat']);
            $table->text('keterangan_lain')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
        Schema::dropIfExists('izin_siswas');
        Schema::dropIfExists('buku_tamu_ortus');
        Schema::dropIfExists('layanan_bks');
        Schema::dropIfExists('siswas');
    }
};