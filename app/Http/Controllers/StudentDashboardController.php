<?php

namespace App\Http\Controllers;

use App\Models\Student;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', auth()->id())
                          ->with('courses')
                          ->first();

        return view('student.dashboard', compact('student'));
    }
}