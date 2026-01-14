<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::where('archived', false)->get();
        return view('subject.index', compact('subjects'));
    }

    public function create()
    {
        return view('subject.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        Subject::create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Subject added successfully.');
    }

    public function archive($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->update(['archived' => true]);
        return back()->with('success', 'Subject archived.');
    }
}
