<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // ✅ TAMBAHKAN INI
    protected $table = 'absensis';

    protected $fillable = ['tanggal', 'siswa_id', 'keterangan', 'keterangan_lain'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}