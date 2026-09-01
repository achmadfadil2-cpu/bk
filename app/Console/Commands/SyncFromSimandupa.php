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

class SyncFromSimandupa extends Command
{
    protected $signature = 'sync:simandupa {--table=all : Tabel yang akan disinkronkan (all, siswa, absensi, izin)}';
    protected $description = 'Sinkronisasi data dari Simandupa ke aplikasi BK';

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
        return 0;
    }

    private function syncSiswa()
    {
        $this->info('👥 Sinkronisasi data siswa...');
        
        $simandupaStudents = SimandupaStudent::where('status_active', 'aktif')->get();
        $count = 0;
        $created = 0;
        $updated = 0;

        foreach ($simandupaStudents as $simStudent) {
            // Ambil nama kelas dari tabel classes
            $className = '-';
            if ($simStudent->class_id) {
                $class = SimandupaClass::where('class_id', $simStudent->class_id)->first();
                $className = $class->class_name ?? $simStudent->class_id;
            }

            $siswa = Siswa::updateOrCreate(
                ['nis' => $simStudent->nis ?? $simStudent->student_id],
                [
                    // ✅ Data dasar
                    'nama' => $simStudent->student_name,
                    'kelas' => $className,
                    'jurusan' => null,
                    'alamat' => $simStudent->address,
                    'no_hp_ortu' => $simStudent->parent_phone,
                    
                    // ✅ Data baru dari Simandupa
                    'student_id' => $simStudent->student_id,
                    'nisn' => $simStudent->nisn,
                    'gender' => $simStudent->gender,
                    'birth_place' => $simStudent->birth_place,
                    'birth_date' => $simStudent->birth_date,
                    'religion' => $simStudent->religion,
                    'entry_year' => $simStudent->entry_year,
                    'parent_name' => $simStudent->parent_name,
                    'parent_email' => $simStudent->parent_email,
                    'parent_relation' => $simStudent->parent_relation,
                    'class_id_simandupa' => $simStudent->class_id,
                ]
            );

            $count++;
            if ($siswa->wasRecentlyCreated) {
                $created++;
                $this->line("  ✅ Baru: {$simStudent->student_name} ({$className})");
            } else {
                $updated++;
            }
        }

        $this->info("  ✓ Selesai: {$count} siswa ({$created} baru, {$updated} diupdate)");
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