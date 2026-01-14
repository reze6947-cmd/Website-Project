<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Subject;

class ArchiveController extends Controller
{
    public function index()
    {
        $teachers = Teacher::where('archived', true)->get();
        $students = Student::where('archived', true)->get();
        $batches = Batch::where('archived', true)->get();
        $subjects = Subject::where('archived', true)->get();

        return view('archive.index', compact('teachers', 'students', 'batches', 'subjects'));
    }
}
