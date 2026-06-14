<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;

class EnrollmentController extends Controller
{
    /**
     * Show all enrollments
     */
    public function index()
    {
        $enrollments = Enrollment::with('student.user', 'course')
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Show form to enroll student in course
     */
    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::all();

        return view('enrollments.create', compact('students', 'courses'));
    }

    /**
     * Store enrollment (student → course)
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        // Prevent duplicate enrollment
        $exists = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->first();

        if ($exists) {
            return back()->with('error', 'Student already enrolled in this course');
        }

        Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'enrollment_date' => now(),
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Student enrolled successfully');
    }

    /**
     * Show single enrollment
     */
    public function show(string $id)
    {
        $enrollment = Enrollment::with('student.user', 'course')
            ->findOrFail($id);

        return view('enrollments.show', compact('enrollment'));
    }

    /**
     * Edit enrollment
     */
    public function edit(string $id)
    {
        $enrollment = Enrollment::findOrFail($id);

        $students = Student::with('user')->get();
        $courses = Course::all();

        return view('enrollments.edit', compact('enrollment', 'students', 'courses'));
    }

    /**
     * Update enrollment
     */
    public function update(Request $request, string $id)
    {
        $enrollment = Enrollment::findOrFail($id);

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        // Prevent duplicate update
        $exists = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->where('id', '!=', $id)
            ->first();

        if ($exists) {
            return back()->with('error', 'This enrollment already exists');
        }

        $enrollment->update([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment updated successfully');
    }

    /**
     * Delete enrollment
     */
  public function destroy(Request $request, $id)
{
    $enrollment = \App\Models\Enrollment::findOrFail($id);

    $enrollment->delete();

    return back()->with('success', 'Student removed from course successfully');
}
}