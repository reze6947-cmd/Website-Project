<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'archived',
        'archived_at',
    ];

    protected $casts = [
        'archived_at' => 'datetime',
        'archived' => 'boolean',
    ];

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'program_subject')
                    ->withTimestamps();
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}