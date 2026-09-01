<?php

namespace App\Models\Simandupa;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $connection = 'simandupa';
    protected $table = 'classes';
    protected $primaryKey = 'class_id';
    
    public $incrementing = false;
    public $timestamps = true;
    
    protected $fillable = [
        'class_id', 'class_name', 'wali_kelas_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id', 'class_id');
    }
}