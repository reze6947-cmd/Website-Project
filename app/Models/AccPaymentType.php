<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccPaymentType extends Model
{
    use HasFactory;

    protected $table = 'acc_payment_types';
    
    protected $fillable = [
        'payment_key',
        'label',
        'due_date',
        'display_order',
        'is_custom',
        'is_misc_fee',
        'is_active',
        'is_archived',
        'archived_at'
    ];

    protected $casts = [
        'is_custom' => 'boolean',
        'is_misc_fee' => 'boolean',
        'archived_at' => 'datetime',
    ];
}