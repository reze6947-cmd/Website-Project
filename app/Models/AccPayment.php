<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccPayment extends Model
{
    use HasFactory;

    protected $table = 'acc_payments';
    
    protected $fillable = [
        'student_id',
        'payment_type',
        'payment_key',
        'amount',
        'or_number',
        'payment_date',
        'due_date',
        'is_misc_fee',
        'notes',
        'uploaded_file_id'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_misc_fee' => 'boolean',
        'payment_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(AccStudent::class, 'student_id');
    }

    public function uploadedFile(): BelongsTo
    {
        return $this->belongsTo(AccUploadedFile::class, 'uploaded_file_id');
    }
}