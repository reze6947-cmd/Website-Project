<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Teacher;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        // $teachers = Teacher::all();
        // $students = Student::all();

        // foreach ($teachers as $teacher) {
        //     foreach ($students->where('batch_id', $teacher->batch_id) as $student) {
        //         Grade::create([
        //             'student_id' => $student->id,
        //             'teacher_id' => $teacher->id,
        //             'subject_id' => $teacher->subject_id,
        //             'grade' => rand(75, 95),
        //         ]);
        //     }
        // }
    }
}
