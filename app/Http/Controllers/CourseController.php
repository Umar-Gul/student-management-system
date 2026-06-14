<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:courses',
            'credit_hours' => 'nullable|numeric',
            'status' => 'required'
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully');
    }

    public function show($id)
{
    $course = Course::with('students.user')->findOrFail($id);

    $students = \App\Models\Student::with('user')->get();

    return view('courses.show', compact('course', 'students'));
}

    public function edit($id)
    {
        $course = Course::findOrFail($id);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'code' => 'required|unique:courses,code,' . $id,
            'credit_hours' => 'nullable|numeric',
            'status' => 'required'
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully');
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();

        return back()->with('success', 'Course deleted successfully');
    }
}