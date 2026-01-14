<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'student_no', 'batch_id', 'program_id', 'class_time', 'archived', 'archived_at'];

    protected $casts = [
        'archived_at' => 'datetime',
    ];

    public function program()
    {
        return $this->belongsTo(\App\Models\Program::class, 'program_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}