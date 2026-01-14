<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // Optionally pass initial data (e.g., students from DB)
        // $students = Student::with('payments')->get(); // If you have models
        // return view('hr.payments', compact('students'));
        
        return view('registrar.payments');
    }
}