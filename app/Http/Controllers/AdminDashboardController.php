<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalStudents     = Student::count();
        $totalCourses      = Course::count();
        $totalEnrollments  = Enrollment::count();
        $activeCourses     = Course::where('status', 'active')->count();

        $latestStudents    = Student::with('user')
                                    ->latest()->take(5)->get();

        $latestEnrollments = Enrollment::with(['student.user', 'course'])
                                        ->latest()->take(5)->get();

        $courseStats       = Course::withCount('students')
                                    ->latest()->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalCourses',
            'totalEnrollments',
            'activeCourses',
            'latestStudents',
            'latestEnrollments',
            'courseStats'
        ));
    }
}