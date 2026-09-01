<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BukuTamuOrtu extends Model
{
    use HasFactory;

    // ✅ TAMBAHKAN INI
    protected $table = 'buku_tamu_ortus';

    protected $fillable = ['tanggal', 'nama_ortu', 'alamat', 'no_hp', 'siswa_id', 'keperluan', 'catatan'];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}