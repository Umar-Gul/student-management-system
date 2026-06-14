@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-slate-800 mb-6">
        Edit Result
    </h1>

    <form method="POST" action="{{ route('results.update', $result->id) }}"
          class="bg-white border rounded-xl p-6 space-y-5 shadow-sm">

        @csrf
        @method('PUT')

        {{-- STUDENT --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Student</label>
            <select name="student_id"
                    class="w-full mt-1 border rounded-lg px-3 py-2">
                @foreach($students as $student)
                    <option value="{{ $student->id }}"
                        {{ $result->student_id == $student->id ? 'selected' : '' }}>
                        {{ $student->user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- COURSE --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Course</label>
            <select name="course_id"
                    class="w-full mt-1 border rounded-lg px-3 py-2">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}"
                        {{ $result->course_id == $course->id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- MARKS --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Marks Obtained</label>
            <input type="number"
                   name="marks_obtained"
                   value="{{ $result->marks_obtained }}"
                   class="w-full mt-1 border rounded-lg px-3 py-2">
        </div>

        {{-- TOTAL MARKS --}}
        <div>
            <label class="text-sm font-medium text-slate-600">Total Marks</label>
            <input type="number"
                   name="total_marks"
                   value="{{ $result->total_marks }}"
                   class="w-full mt-1 border rounded-lg px-3 py-2">
        </div>

        {{-- BUTTON --}}
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">
            Update Result
        </button>

    </form>

</div>

@endsection