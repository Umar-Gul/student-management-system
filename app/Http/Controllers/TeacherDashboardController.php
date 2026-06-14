<?php

namespace App\Http\Controllers;

use App\Models\Course;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $myCourses = Course::where('teacher_id', auth()->id())
                           ->withCount('students')
                           ->get();

        return view('teacher.dashboard', compact('myCourses'));
    }
}