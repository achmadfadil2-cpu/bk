<?php

namespace App\Models\Simandupa;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $connection = 'simandupa';
    protected $table = 'students';
    protected $primaryKey = 'student_id';
    
    public $timestamps = true;
    
    protected $fillable = [
        'student_id', 'nis', 'nisn', 'student_name', 'gender', 
        'birth_place', 'birth_date', 'address', 'religion',
        'class_id', 'entry_year', 'status_active',
        'parent_id', 'parent_name', 'parent_phone', 
        'parent_email', 'parent_relation'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke kelas
    public function class()
    {
        return $this->belongsTo(Classroom::class, 'class_id', 'class_id');
    }

    // Relasi ke absensi
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'student_id');
    }

    // Relasi ke izin
    public function permits()
    {
        return $this->hasMany(StudentPermit::class, 'student_id', 'student_id');
    }
}