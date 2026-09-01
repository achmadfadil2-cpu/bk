<?php

namespace App\Models\Simandupa;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $connection = 'simandupa';
    protected $table = 'attendance';
    protected $primaryKey = 'attendance_id';
    
    public $incrementing = false;
    public $timestamps = false;
    
    protected $fillable = [
        'attendance_id', 'student_id', 'student_name', 'class_id',
        'attendance_date', 'attendance_time', 'status',
        'scanner_id', 'notification_sent'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'attendance_time' => 'datetime',
        'notification_sent' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function class()
    {
        return $this->belongsTo(Classroom::class, 'class_id', 'class_id');
    }
}