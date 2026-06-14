@extends('layouts.app')

@section('content')

<div class="flex flex-wrap gap-3 mb-6">

    <a href="{{ route('attendance.bulk') }}"
       class="px-4 py-2 rounded-lg bg-white border text-slate-700 text-sm font-medium">
        Bulk Attendance
    </a>

    <a href="{{ route('attendance.index') }}"
       class="px-4 py-2 rounded-lg bg-white border text-slate-700 text-sm font-medium">
        Attendance Records
    </a>

    <a href="{{ route('attendance.create') }}"
       class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium">
        Manual Attendance
    </a>

</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Mark Attendance</h1>
        <p class="text-sm text-slate-500">Record student attendance manually</p>
    </div>

    {{-- CARD --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">

        <form method="POST" action="{{ route('attendance.store') }}" class="space-y-5">
            @csrf

            {{-- STUDENT --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Student
                </label>

                <select name="student_id"
                        class="w-full border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- COURSE --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Course
                </label>

                <select name="course_id"
                        class="w-full border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- DATE --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Date
                </label>

                <input type="date"
                       name="date"
                       value="{{ date('Y-m-d') }}"
                       class="w-full border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            {{-- STATUS --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Status
                </label>

                <div class="grid grid-cols-2 gap-3">

                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="present" class="hidden peer" checked>
                        <div class="peer-checked:bg-green-100 peer-checked:text-green-700 border rounded-lg p-3 text-center hover:bg-slate-50">
                            Present
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="absent" class="hidden peer">
                        <div class="peer-checked:bg-red-100 peer-checked:text-red-700 border rounded-lg p-3 text-center hover:bg-slate-50">
                            Absent
                        </div>
                    </label>

                </div>
            </div>

            {{-- BUTTON --}}
            <div class="pt-2">
                <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg transition">
                    Save Attendance
                </button>
            </div>

        </form>

    </div>

</div>

@endsection