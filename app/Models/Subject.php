<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit_code',
        'category',
        'archived',
        'archived_at',
    ];

    protected $casts = [
        'archived' => 'boolean',
        'archived_at' => 'datetime',
    ];

    /**
     * The programs that this subject belongs to.
     */
    public function programs()
    {
        return $this->belongsToMany(Program::class, 'program_subject')
                    ->withTimestamps();
    }

    /**
     * Teacher assignments for this subject across batches.
     */
    public function teacherSubjectBatches()
    {
        return $this->hasMany(TeacherSubjectBatch::class);
    }
}