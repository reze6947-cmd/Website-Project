<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'archived',
        'archived_at',
    ];

    protected $casts = [
        'archived' => 'boolean',
        'archived_at' => 'datetime',
    ];

    // A batch belongs to a program
    // public function program()
    // {
    //     return $this->belongsTo(Program::class);
    // }

    // A batch may have multiple subjects (many-to-many)
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'batch_subject', 'batch_id', 'subject_id')->withTimestamps();
    }

    // Backwards-compatible accessor for $batch->subject (returns first subject or null)
    public function getSubjectAttribute()
    {
        return $this->subjects()->first();
    }

    // A batch has many students
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function teacherSubjectBatches()
    {
        return $this->hasMany(TeacherSubjectBatch::class);
    }
}
