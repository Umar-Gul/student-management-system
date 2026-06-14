<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\Student;
use App\Models\Course;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with(['student.user', 'course'])
            ->latest()
            ->get();

        return view('results.index', compact('results'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        $courses = Course::all();

        return view('results.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'course_id' => 'required',
            'marks_obtained' => 'required|numeric',
            'total_marks' => 'required|numeric',
        ]);

        $percentage = ($request->marks_obtained / $request->total_marks) * 100;

        $grade = $this->calculateGrade($percentage);

        Result::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
            ],
            [
                'marks_obtained' => $request->marks_obtained,
                'total_marks' => $request->total_marks,
                'percentage' => $percentage,
                'grade' => $grade,
            ]
        );

        return redirect()->route('results.index')
            ->with('success', 'Result saved successfully');
    }

    private function calculateGrade($percentage)
    {
        if ($percentage >= 80) return 'A+';
        if ($percentage >= 70) return 'A';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C';
        return 'F';
    }

    public function edit($id)
{
    $result = Result::findOrFail($id);
    $students = Student::with('user')->get();
    $courses = Course::all();

    return view('results.edit', compact('result', 'students', 'courses'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'student_id' => 'required',
        'course_id' => 'required',
        'marks_obtained' => 'required|integer',
        'total_marks' => 'required|integer'
    ]);

    $percentage = ($request->marks_obtained / $request->total_marks) * 100;

    if ($percentage >= 90) $grade = 'A+';
    elseif ($percentage >= 80) $grade = 'A';
    elseif ($percentage >= 70) $grade = 'B';
    elseif ($percentage >= 60) $grade = 'C';
    elseif ($percentage >= 50) $grade = 'D';
    else $grade = 'F';

    $result = Result::findOrFail($id);

    $result->update([
        'student_id' => $request->student_id,
        'course_id' => $request->course_id,
        'marks_obtained' => $request->marks_obtained,
        'total_marks' => $request->total_marks,
        'percentage' => $percentage,
        'grade' => $grade,
    ]);

    return redirect()->route('results.index')
        ->with('success', 'Result updated successfully');
} 
public function destroy($id)
{
    $result = Result::findOrFail($id);
    $result->delete();

    return back()->with('success', 'Result deleted successfully');
}


public function analytics()
{
    $results = Result::all();

    $totalResults = $results->count();

    $passed = $results->where('grade', '!=', 'F')->count();
    $failed = $results->where('grade', 'F')->count();

    $averageScore = $results->avg('percentage');
    $highestScore = $results->max('percentage');

    $gradeDistribution = [
        'A+' => $results->where('grade', 'A+')->count(),
        'A'  => $results->where('grade', 'A')->count(),
        'B'  => $results->where('grade', 'B')->count(),
        'C'  => $results->where('grade', 'C')->count(),
        'D'  => $results->where('grade', 'D')->count(),
        'F'  => $results->where('grade', 'F')->count(),
    ];

    return view('results.analytics', compact(
        'totalResults',
        'passed',
        'failed',
        'averageScore',
        'highestScore',
        'gradeDistribution'
    ));
}
}