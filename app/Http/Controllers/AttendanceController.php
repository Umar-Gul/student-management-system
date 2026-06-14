<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Course;

class AttendanceController extends Controller
{
    // SHOW ALL ATTENDANCE
    public function index()
    {
        $attendances = Attendance::with(['student.user', 'course'])
            ->latest()
            ->paginate(10);

        return view('attendance.index', compact('attendances'));
    }

    // CREATE SINGLE
    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::all();

        return view('attendance.create', compact('students', 'courses'));
    }

    // STORE SINGLE ATTENDANCE
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'course_id' => 'required',
            'attendance_date' => 'required|date',
            'status' => 'required'
        ]);

        Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'attendance_date' => $request->attendance_date,
            ],
            [
                'status' => $request->status
            ]
        );

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance marked successfully');
    }

    // BULK CREATE PAGE
    public function bulkCreate(Request $request)
    {
        $courses = Course::all();
        $students = collect();
        $selectedCourse = null;

        if ($request->course_id) {
            $selectedCourse = Course::find($request->course_id);

            $students = Student::with('user')
                ->whereHas('enrollments', function ($q) use ($request) {
                    $q->where('course_id', $request->course_id);
                })
                ->get();
        }

        return view('attendance.bulk', compact(
            'courses',
            'students',
            'selectedCourse'
        ));
    }

    // BULK STORE
    public function bulkStore(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'attendance_date' => 'required|date',
            'attendance' => 'required|array'
        ]);

        foreach ($request->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'course_id' => $request->course_id,
                    'attendance_date' => $request->attendance_date,
                ],
                [
                    'status' => $status
                ]
            );
        }

        return back()->with('success', 'Saved');
    }
}