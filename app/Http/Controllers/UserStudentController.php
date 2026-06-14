<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserStudentController extends Controller
{
    public function create()
    {
        return view('user_student.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'roll_number' => 'required|unique:students,roll_number',
            'phone' => 'required',
            'gender' => 'required|in:male,female',
            'status' => 'required|in:active,inactive',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {

            DB::beginTransaction();

            $imagePath = null;

            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')
                    ->store('profiles', 'public');
            }

            $studentRole = Role::where('slug', 'student')->first();

            if (!$studentRole) {
                return back()->with('error', 'Student role not found.');
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $studentRole->id,
                'profile_image' => $imagePath,
            ]);

            Student::create([
                'user_id' => $user->id,
                'roll_number' => $request->roll_number,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'status' => $request->status,
            ]);

            DB::commit();

            return redirect()
                ->route('students.index')
                ->with('success', 'Student Created Successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}