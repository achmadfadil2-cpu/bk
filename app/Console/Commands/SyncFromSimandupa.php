<?php

namespace App\Console\Commands;

use App\Models\Simandupa\Student as SimandupaStudent;
use App\Models\Simandupa\Attendance as SimandupaAttendance;
use App\Models\Simandupa\StudentPermit as SimandupaPermit;
use App\Models\Simandupa\Classroom as SimandupaClass;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\IzinSiswa;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SyncFromSimandupa extends Command
{
    protected $signature = 'sync:simandupa {--table=all : Tabel yang akan disinkronkan (all, siswa, absensi, izin)}';
    protected $description = 'Sinkronisasi data dari Simandupa ke aplikasi BK';

    /** Jumlah baris yang gagal disinkronkan (untuk exit code) */
    private int $failedCount = 0;

    public function handle()
    {
        $table = $this->option('table');

        $this->info('🔄 Memulai sinkronisasi dari Simandupa...');

        if ($table === 'all' || $table === 'siswa') {
            $this->syncSiswa();
        }

        if ($table === 'all' || $table === 'absensi') {
            $this->syncAbsensi();
        }

        if ($table === 'all' || $table === 'izin') {
            $this->syncIzin();
        }

        $this->info('✅ Sinkronisasi selesai!');
        return $this->failedCount > 0 ? 2 : 0;
    }

    private function syncSiswa()
    {
        $this->info('👥 Sinkronisasi data siswa...');

        // Pastikan koneksi ke database Simandupa bisa dibuka (error jelas jika gagal)
        DB::connection('simandupa')->getPdo();

        // Ambil semua nama kelas sekali saja (sebelumnya 1 query per siswa)
        $classNames = SimandupaClass::pluck('class_name', 'class_id');

        $total = $created = $updated = $skipped = $failed = 0;

        SimandupaStudent::where('status_active', 'aktif')
            ->orderBy('student_id')
            ->chunk(200, function ($students) use ($classNames, &$total, &$created, &$updated, &$skipped, &$failed) {
                foreach ($students as $simStudent) {
                    $nis = $simStudent->nis ?: $simStudent->student_id;

                    if (blank($nis)) {
                        $skipped++;
                        continue;
                    }

                    try {
                        $className = $simStudent->class_id
                            ? ($classNames[$simStudent->class_id] ?? $simStudent->class_id)
                            : '-';

                        $birthDate = $simStudent->birth_date;
                        if (!$birthDate || $birthDate->year < 1900) {
                            $birthDate = null; // buang tanggal kosong / 0000-00-00
                        }

                        $siswa = Siswa::updateOrCreate(
                            ['nis' => (string) $nis],
                            [
                                'nama' => $simStudent->student_name,
                                'kelas' => $className,
                                'jurusan' => null,
                                'alamat' => $simStudent->address,
                                'no_hp_ortu' => $simStudent->parent_phone,

                                'student_id' => $simStudent->student_id,
                                'nisn' => $simStudent->nisn,
                                'gender' => $this->normalizeGender($simStudent->gender),
                                'birth_place' => $simStudent->birth_place,
                                'birth_date' => $birthDate,
                                'religion' => $simStudent->religion,
                                'entry_year' => $this->normalizeYear($simStudent->entry_year),
                                'parent_name' => $simStudent->parent_name,
                                'parent_email' => $simStudent->parent_email,
                                'parent_relation' => $this->normalizeRelation($simStudent->parent_relation),
                                'class_id_simandupa' => $simStudent->class_id,
                            ]
                        );

                        $total++;
                        $siswa->wasRecentlyCreated ? $created++ : $updated++;
                    } catch (\Throwable $e) {
                        // Satu baris bermasalah tidak boleh menggagalkan semuanya
                        $failed++;
                        $this->failedCount++;
                        Log::warning('Sync siswa gagal', [
                            'student_id' => $simStudent->student_id,
                            'nama' => $simStudent->student_name,
                            'error' => $e->getMessage(),
                        ]);
                        if ($failed <= 10) {
                            $this->warn("  ⚠ Gagal: {$simStudent->student_name} — " . Str::limit($e->getMessage(), 150));
                        }
                    }
                }
            });

        $this->info("  ✓ Selesai: {$total} siswa ({$created} baru, {$updated} diupdate, {$skipped} dilewati tanpa NIS, {$failed} gagal)");
    }

    private function normalizeGender($value): ?string
    {
        $v = strtolower(trim((string) $value));

        return match (true) {
            in_array($v, ['l', 'laki-laki', 'laki laki', 'pria', 'male', 'm'], true) => 'L',
            in_array($v, ['p', 'perempuan', 'wanita', 'female', 'f'], true) => 'P',
            default => null,
        };
    }

    private function normalizeRelation($value): ?string
    {
        $v = strtolower(trim((string) $value));

        return match (true) {
            in_array($v, ['ayah', 'bapak', 'father'], true) => 'ayah',
            in_array($v, ['ibu', 'mother'], true) => 'ibu',
            in_array($v, ['wali', 'guardian'], true) => 'wali',
            default => null,
        };
    }

    private function normalizeYear($value): ?int
    {
        // Menerima "2023", "2023/2024", dst. → ambil tahun 4 digit pertama
        return preg_match('/(19|20)\d{2}/', (string) $value, $m) ? (int) $m[0] : null;
    }

    private function syncAbsensi()
    {
        $this->info('📅 Sinkronisasi data absensi...');
        
        $simandupaAbsensi = SimandupaAttendance::where('attendance_date', '>=', now()->subDays(30))->get();
        $count = 0;

        foreach ($simandupaAbsensi as $simAbsen) {
            $statusMap = [
                'hadir' => 'Hadir',
                'terlambat' => 'Terlambat',
                'sangat terlambat' => 'Terlambat',
                'tidak hadir' => 'Alpha',
                'pulang' => 'Pulang',
            ];

            $status = $statusMap[$simAbsen->status] ?? 'Hadir';

            $exists = Absensi::whereDate('tanggal', $simAbsen->attendance_date)
                ->whereHas('siswa', function($q) use ($simAbsen) {
                    $q->where('student_id', $simAbsen->student_id);
                })->exists();

            if (!$exists) {
                $siswa = Siswa::where('student_id', $simAbsen->student_id)->first();
                
                if ($siswa) {
                    Absensi::create([
                        'tanggal' => $simAbsen->attendance_date,
                        'siswa_id' => $siswa->id,
                        'keterangan' => $status,
                        'keterangan_lain' => "Jam: " . $simAbsen->attendance_time,
                    ]);
                    $count++;
                }
            }
        }

        $this->info("  ✓ Selesai: {$count} absensi baru ditambahkan");
    }

    private function syncIzin()
    {
        $this->info(' Sinkronisasi data izin...');
        
        $simandupaPermits = SimandupaPermit::where('status', 'dibuat')
            ->where('permit_date', '>=', now()->subDays(30))
            ->get();
        
        $count = 0;

        foreach ($simandupaPermits as $simPermit) {
            $jenisMap = [
                'izin_keluar' => 'Izin Keluar',
                'izin_pulang' => 'Izin Pulang',
                'izin_sakit' => 'Izin UKS',
                'lainnya' => 'Izin Keluar',
            ];

            $jenisIzin = $jenisMap[$simPermit->permit_type] ?? 'Izin Keluar';

            $exists = IzinSiswa::whereDate('tanggal', $simPermit->permit_date)
                ->whereHas('siswa', function($q) use ($simPermit) {
                    $q->where('student_id', $simPermit->student_id);
                })->exists();

            if (!$exists) {
                $siswa = Siswa::where('student_id', $simPermit->student_id)->first();
                
                if ($siswa) {
                    IzinSiswa::create([
                        'tanggal' => $simPermit->permit_date,
                        'siswa_id' => $siswa->id,
                        'jenis_izin' => $jenisIzin,
                        'alasan' => $simPermit->reason,
                        'jam_keluar' => date('H', strtotime($simPermit->permit_time)),
                        'status' => 'Disetujui',
                    ]);
                    $count++;
                }
            }
        }

        $this->info("  ✓ Selesai: {$count} izin baru ditambahkan");
    }
}