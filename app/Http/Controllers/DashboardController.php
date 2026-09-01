<?php

namespace App\Http\Controllers;

use App\Models\Simandupa\Student as SimandupaStudent;
use App\Models\Simandupa\Attendance as SimandupaAttendance;
use App\Models\Simandupa\StudentPermit as SimandupaPermit;
use App\Models\LayananBK;
use App\Models\BukuTamuOrtu;
use App\Models\IzinSiswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================================
        // DATA DARI SIMANDUPA (Real-time)
        // ============================================
        $totalSiswaSimandupa = SimandupaStudent::where('status_active', 'aktif')->count();
        $absensiHariIni = SimandupaAttendance::whereDate('attendance_date', today())->count();
        $terlambatHariIni = SimandupaAttendance::whereDate('attendance_date', today())
            ->whereIn('status', ['terlambat', 'sangat terlambat'])->count();
        $tidakHadirHariIni = SimandupaAttendance::whereDate('attendance_date', today())
            ->where('status', 'tidak hadir')->count();
        $izinSimandupaHariIni = SimandupaPermit::whereDate('permit_date', today())
            ->where('status', 'dibuat')->count();

        // ============================================
        // DATA DARI APLIKASI BK
        // ============================================
        $layananHariIni = LayananBK::whereDate('created_at', today())->count();
        $bukuTamuHariIni = BukuTamuOrtu::whereDate('created_at', today())->count();
        $izinPending = IzinSiswa::where('status', 'Pending')->count();

        // ============================================
        // DATA GABUNGAN UNTUK VIEW
        // ============================================
        $data = [
            'total_siswa' => $totalSiswaSimandupa,
            'layanan_hari_ini' => $layananHariIni,
            'buku_tamu_hari_ini' => $bukuTamuHariIni,
            'izin_pending' => $izinPending,
            'absensi_hari_ini' => $absensiHariIni,
            'terlambat_hari_ini' => $terlambatHariIni,
            'tidak_hadir_hari_ini' => $tidakHadirHariIni,
            'izin_simandupa_hari_ini' => $izinSimandupaHariIni,
        ];

        // ============================================
        // DATA UNTUK WIDGET (yang dibutuhkan view)
        // ============================================
        
        // ✅ Layanan terbaru (dari aplikasi BK)
        $layanan_terbaru = LayananBK::with('siswa')->latest()->take(5)->get();

        // ✅ Izin terbaru (dari aplikasi BK)
        $izin_terbaru = IzinSiswa::with('siswa')->latest()->take(5)->get();

        // ✅ Siswa terlambat terbanyak (dari Simandupa, 7 hari terakhir)
        $siswaTerlambat = SimandupaAttendance::select('student_id')
            ->whereIn('status', ['terlambat', 'sangat terlambat'])
            ->whereDate('attendance_date', '>=', now()->subDays(7))
            ->groupBy('student_id')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $student = SimandupaStudent::find($item->student_id);
                $total = SimandupaAttendance::where('student_id', $item->student_id)
                    ->whereIn('status', ['terlambat', 'sangat terlambat'])
                    ->whereDate('attendance_date', '>=', now()->subDays(7))
                    ->count();
                return [
                    'nama' => $student->student_name ?? 'Unknown',
                    'kelas' => $student->class_id ?? '-',
                    'total' => $total,
                ];
            });

        // ✅ Siswa tidak hadir hari ini (dari Simandupa)
        $siswaTidakHadir = SimandupaAttendance::with('student')
            ->whereDate('attendance_date', today())
            ->where('status', 'tidak hadir')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'data', 
            'layanan_terbaru', 
            'izin_terbaru', 
            'siswaTerlambat',
            'siswaTidakHadir'
        ));
    }
}