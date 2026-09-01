<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'nama', 'kelas', 'jurusan', 'alamat', 'no_hp_ortu',
        // ✅ Field baru dari Simandupa
        'student_id', 'nisn', 'gender', 'birth_place', 'birth_date',
        'religion', 'entry_year', 'parent_name', 'parent_email',
        'parent_relation', 'class_id_simandupa'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // Accessor untuk label gender
    public function getGenderLabelAttribute()
    {
        return $this->gender === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    // Accessor untuk label parent relation
    public function getParentRelationLabelAttribute()
    {
        return match($this->parent_relation) {
            'ayah' => 'Ayah',
            'ibu' => 'Ibu',
            'wali' => 'Wali',
            default => '-'
        };
    }

    public function layananBks()
    {
        return $this->hasMany(LayananBK::class);
    }

    public function bukuTamuOrtus()
    {
        return $this->hasMany(BukuTamuOrtu::class);
    }

    public function izinSiswas()
    {
        return $this->hasMany(IzinSiswa::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}