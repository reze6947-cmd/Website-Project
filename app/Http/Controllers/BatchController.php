<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index()
    {
        $batches = Batch::with(['teachers', 'students'])->where('archived', false)->get();
        return view('batch.index', compact('batches'));
    }

    public function create()
    {
        return view('batch.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        Batch::create($request->all());
        return redirect()->route('batches.index')->with('success', 'Batch created successfully.');
    }

    public function archive($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->update(['archived' => true]);
        return back()->with('success', 'Batch archived.');
    }
}
