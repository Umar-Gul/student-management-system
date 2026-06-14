<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;

class StudentController extends Controller
{
    public function importForm()
{
    return view('students.import');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv,xls'
    ]);

    Excel::import(new StudentsImport, $request->file('file'));

    return redirect()->route('students.index')
        ->with('success', 'Students imported successfully 🎉');
}

public function export()
{
    return Excel::download(new StudentsExport, 'students.xlsx');
}
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $students = Student::with('user')->latest()->get();

    return view('students.index', compact('students'));
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $users = User::whereDoesntHave('student')->get();

    return view('students.create', compact('users'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'roll_number' => 'required|unique:students',
        'phone' => 'nullable',
        'gender' => 'required',
        'status' => 'required'
    ]);

    Student::create($request->all());

    return redirect()->route('students.index')
        ->with('success', 'Student created successfully');
}

    /**
     * Display the specified resource.
     */
public function show($id)
{
    $student = Student::with(['user', 'courses'])->findOrFail($id);

    return view('students.show', compact('student'));
}

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
{
    $student = Student::findOrFail($id);
    $users = User::all();

    return view('students.edit', compact('student', 'users'));
}

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $student = Student::with('user')->findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $student->user->id,
        'roll_number' => 'required|unique:students,roll_number,' . $id,
        'phone' => 'nullable',
        'gender' => 'required',
        'status' => 'required',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Update Profile Image
    |--------------------------------------------------------------------------
    */
    if ($request->hasFile('profile_image')) {

        // Delete old image
        if ($student->user->profile_image) {
            Storage::disk('public')
                ->delete($student->user->profile_image);
        }

        // Upload new image
        $imagePath = $request->file('profile_image')
            ->store('profiles', 'public');

        $student->user->update([
            'profile_image' => $imagePath
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update User Table
    |--------------------------------------------------------------------------
    */
    $student->user->update([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    /*
    |--------------------------------------------------------------------------
    | Update Student Table
    |--------------------------------------------------------------------------
    */
    $student->update([
        'roll_number' => $request->roll_number,
        'phone' => $request->phone,
        'gender' => $request->gender,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('students.index')
        ->with('success', 'Student updated successfully');
}

public function destroy($id)
{
    $student = Student::with('user')->findOrFail($id);

    // Delete profile image if exists
    if ($student->user && $student->user->profile_image) {
        Storage::disk('public')->delete($student->user->profile_image);
    }

    // Delete user (student will also be removed if cascade OR manually)
    $student->user->delete();

    // Delete student record
    $student->delete();

    return redirect()->route('students.index')
        ->with('success', 'Student deleted successfully');
}
}
