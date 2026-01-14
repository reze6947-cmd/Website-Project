<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name', 
        'parent_course', 
        'is_active',
        'description'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    // Relationship to get all sub-courses (courses with this as parent)
    public function subCourses()
    {
        return $this->hasMany(Course::class, 'parent_course', 'name');
    }
    
    // Scope for active courses
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    // Scope for courses by parent
    public function scopeByParent($query, $parentCourse)
    {
        return $query->where('parent_course', $parentCourse);
    }
    
   
}