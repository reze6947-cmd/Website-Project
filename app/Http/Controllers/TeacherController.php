<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Batch;
use App\Models\Subject;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index()
    {
        $teacher = auth('teacher')->user();

        // Get the teacher's assigned subject(s)
        $subjects = Subject::where('id', $teacher->subject_id)->get();

        return view('teacher.dashboard', compact('teacher', 'subjects'));
    }

    /**
     * Display all batches for a specific subject.
     */
    public function showBatches($subjectId)
    {
        $subject = Subject::findOrFail($subjectId);

        // Get all batches that include this subject
        $batches = Batch::whereHas('subjects', function ($q) use ($subjectId) {
            $q->where('id', $subjectId);
        })->get();

        return view('teacher.batches', compact('subject', 'batches'));
    }

    /**
     * Display the students for a specific batch.
     */
    public function show($batchId)
    {
        $teacher = auth('teacher')->user();

        // Load batch along with students and subjects
        $batch = Batch::with('students', 'subjects')->findOrFail($batchId);
        $students = $batch->students;
        // Choose the first subject as a default when a batch has multiple subjects
        $subject = $batch->subjects->first();

        // Pass teacher_id and subject_id for grade tracking
        $teacher_id = $teacher->id;
        $subject_id = $subject->id ?? null;

        return view('teacher.students', compact('batch', 'students', 'teacher_id', 'subject_id', 'subject'));
    }
}
