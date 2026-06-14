@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-slate-800 mb-6">
        Add Result
    </h1>

    <form action="{{ route('results.store') }}" method="POST"
          class="bg-white border rounded-xl p-6 space-y-5 shadow-sm">

        @csrf

        {{-- STUDENT --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Student</label>
            <select name="student_id"
                    class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500">
                @foreach($students as $student)
                    <option value="{{ $student->id }}">
                        {{ $student->user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- COURSE --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Course</label>
            <select name="course_id"
                    class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- MARKS OBTAINED --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Marks Obtained</label>
            <input type="number" name="marks_obtained"
                   class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- TOTAL MARKS --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Total Marks</label>
            <input type="number" name="total_marks"
                   class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500">
        </div>

        {{-- BUTTON --}}
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">
            Save Result
        </button>

    </form>

</div>

@endsection