<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccUploadedFile extends Model
{
    use HasFactory;

    protected $table = 'acc_uploaded_files';
    
    protected $fillable = [
        'filename',
        'original_name',
        'course',
        'batch_name',
        'student_count',
        'payment_count',
        'total_amount',
        'payment_due_map',
        'is_archived',
        'archived_at'
    ];

    protected $casts = [
        'archived_at' => 'datetime',
        'payment_due_map' => 'array'
    ];

    public function students(): HasMany
    {
        return $this->hasMany(AccStudent::class, 'uploaded_file_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(AccPayment::class, 'uploaded_file_id');
    }
}