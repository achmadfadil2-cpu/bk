<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\LayananBKController;
use App\Http\Controllers\BukuTamuOrtuController;
use App\Http\Controllers\IzinSiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('siswas', SiswaController::class);
Route::resource('layanan-bk', LayananBKController::class);
Route::resource('buku-tamu-ortu', BukuTamuOrtuController::class);
Route::resource('izin-siswa', IzinSiswaController::class);
Route::resource('absensi', AbsensiController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::post('/izin-siswa/{izinSiswa}/approve', [IzinSiswaController::class, 'approve'])->name('izin-siswa.approve');
Route::post('/izin-siswa/{izinSiswa}/reject', [IzinSiswaController::class, 'reject'])->name('izin-siswa.reject');
});
// Route untuk sync manual dari Simandupa (wajib login)
Route::middleware('auth')->post('/sync/simandupa/siswa', function () {
    set_time_limit(300);

    try {
        $exit = Artisan::call('sync:simandupa', ['--table' => 'siswa']);

        $summary = collect(explode("\n", Artisan::output()))
            ->map(fn ($line) => trim($line))
            ->filter(fn ($line) => preg_match('/Selesai|Gagal/iu', $line))
            ->implode(' | ');
    } catch (\Throwable $e) {
        Log::error('Sinkronisasi siswa dari Simandupa gagal', ['exception' => $e]);

        return back()->with('error', 'Sinkronisasi gagal: ' . Str::limit($e->getMessage(), 200));
    }

    if ($exit !== 0) {
        return back()->with('error', 'Sinkronisasi selesai dengan sebagian data gagal. ' . $summary);
    }

    return back()->with('success', 'Sinkronisasi siswa dari Simandupa berhasil! ' . $summary);
})->name('sync.simandupa.siswa');
// Route AJAX untuk load siswa berdasarkan kelas
Route::get('/api/siswa-by-kelas/{kelas}', function($kelas) {
    $siswas = \App\Models\Siswa::where('kelas', $kelas)
        ->orderBy('nama')
        ->get(['id', 'nis', 'nama', 'student_id']);
    
    return response()->json($siswas);
})->name('api.siswa-by-kelas');

// Route AJAX untuk get daftar kelas unik
Route::get('/api/daftar-kelas', function() {
    $kelas = \App\Models\Siswa::distinct()
        ->pluck('kelas')
        ->sort()
        ->values();
    
    return response()->json($kelas);
})->name('api.daftar-kelas');
// Get siswa berdasarkan kelas
Route::get('/api/siswa-by-kelas/{kelas}', function($kelas) {
    $siswas = \App\Models\Siswa::where('kelas', $kelas)
        ->orderBy('nama')
        ->get(['id', 'nis', 'nama', 'student_id']);
    
    return response()->json($siswas);
})->name('api.siswa-by-kelas');
require __DIR__.'/auth.php';


