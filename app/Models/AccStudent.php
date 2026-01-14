<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccStudent extends Model
{
    use HasFactory;

    protected $table = 'acc_students';
    
    protected $fillable = [
        'student_code',
        'student_number',
        'name',
        'batch',
        'batch_schedule',
        'vc_info',
        'uploaded_file_id'
    ];

    public function uploadedFile(): BelongsTo
    {
        return $this->belongsTo(AccUploadedFile::class, 'uploaded_file_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(AccPayment::class, 'student_id');
    }
    public function scopeForMainCourse($query, $mainCourseNames)
{
    $mainCourseNames = is_array($mainCourseNames) ? $mainCourseNames : [$mainCourseNames];

    $subCourses = Course::whereIn('parent_course', $mainCourseNames)->pluck('name');

    $allCourses = $subCourses->merge($mainCourseNames)->unique();

    return $query->whereHas('uploadedFile', function($q) use ($allCourses) {
        foreach ($allCourses as $course) {
            $q->orWhere('course', 'like', "%{$course}%");
        }
    });
}
}