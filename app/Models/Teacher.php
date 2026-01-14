<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'subject_id', 'batch_id', 'archived', 'avatar', 'archived_at'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'archived' => 'boolean',
        'archived_at' => 'datetime',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function assignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    
    public function subjectBatches()
    {
        return $this->hasMany(TeacherSubjectBatch::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject_batches', 'teacher_id', 'subject_id')->distinct();
    }

    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'teacher_subject_batches', 'teacher_id', 'batch_id')->distinct();
    }
}