<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Http\Request;
use PDF;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['student', 'teacher', 'subject'])->get();
        return view('grade.index', compact('grades'));
    }

    public function edit($student_id, $subject_id)
    {
        $grade = Grade::where('student_id', $student_id)->where('subject_id', $subject_id)->first();
        return view('grade.edit', compact('grade'));
    }

    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);
        $grade->update(['grade' => $request->grade]);
        return back()->with('success', 'Grade updated successfully.');
    }

    public function downloadPdf($batch_id)
    {
        $grades = Grade::whereHas('student', function ($q) use ($batch_id) {
            $q->where('batch_id', $batch_id);
        })->with(['student', 'subject'])->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.batch-grades', compact('grades'));
        return $pdf->download('batch-grades.pdf');
    }
}
