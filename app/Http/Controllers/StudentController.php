<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Batch;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('batch')->where('archived', false)->get();
        return view('student.index', compact('students'));
    }

    public function create()
    {
        $batches = Batch::all();
        return view('student.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'batch_id' => 'required',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function archive($id)
    {
        $student = Student::findOrFail($id);
        $student->update(['archived' => true]);
        return back()->with('success', 'Student archived.');
    }
}
