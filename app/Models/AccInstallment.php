<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccInstallment extends Model {
    use HasFactory;

    protected $table = 'acc_installments';
    protected $fillable = ['key', 'name', 'due_date', 'description', 'is_misc_fee', 'is_custom', 'order'];

    public function payments() {
        return $this->hasMany(AccPayment::class, 'installment_id');
    }
}