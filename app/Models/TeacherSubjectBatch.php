<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherSubjectBatch extends Model
{
    use HasFactory;

    protected $table = 'teacher_subject_batches'; // Add this line

    protected $fillable = ['teacher_id', 'subject_id', 'batch_id'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}