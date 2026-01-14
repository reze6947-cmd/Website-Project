<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AccBatch extends Model {
    protected $table = 'acc_batches';
    protected $fillable = ['batch_name', 'upload_date'];
    public function students() { return $this->hasMany(AccStudent::class, 'acc_batch_id'); }
}