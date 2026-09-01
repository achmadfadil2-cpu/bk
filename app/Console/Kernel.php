protected function schedule(Schedule $schedule)
{
    // Sinkron siswa setiap hari jam 06:00
    $schedule->command('sync:simandupa --table=siswa')->dailyAt('06:00');
    
    // Sinkron absensi setiap 30 menit
    $schedule->command('sync:simandupa --table=absensi')->everyThirtyMinutes();
    
    // Sinkron izin setiap jam
    $schedule->command('sync:simandupa --table=izin')->hourly();
}