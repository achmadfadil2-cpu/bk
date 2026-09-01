<?php

namespace App\Models\Simandupa;

use Illuminate\Database\Eloquent\Model;

class StudentPermit extends Model
{
    protected $connection = 'simandupa';
    protected $table = 'student_permits';
    protected $primaryKey = 'permit_id';
    
    public $incrementing = false;
    public $timestamps = true;
    
    protected $fillable = [
        'permit_id', 'teacher_id', 'teacher_name', 'student_id',
        'student_name', 'nis', 'nisn', 'class_id',
        'wali_kelas_id', 'wali_kelas_name', 'permit_type',
        'permit_date', 'permit_time', 'reason', 'status'
    ];

    protected $casts = [
        'permit_date' => 'date',
        'permit_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}