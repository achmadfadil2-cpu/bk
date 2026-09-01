<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananBK extends Model
{
    use HasFactory;

    // ✅ TAMBAHKAN INI
    protected $table = 'layanan_bks';

    protected $fillable = ['tanggal', 'siswa_id', 'jenis_layanan', 'bidang_bimbingan', 'keterangan', 'tindak_lanjut'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}