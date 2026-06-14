@extends('layouts.app')

@section('page-title', 'Enroll Student')

@section('content')

{{-- PAGE HEADER --}}
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-6">

    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">
            Enroll Student in Course
        </h1>
        <p class="text-sm text-slate-500">
            Assign students to courses easily from here
        </p>
    </div>

    <a href="{{ route('enrollments.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-lg transition">
        ⬅ Back
    </a>

</div>

{{-- ERROR --}}
@if(session('error'))
    <div class="flex items-center gap-2 px-4 py-3 mb-5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
        <i class="ti ti-alert-circle text-lg"></i>
        {{ session('error') }}
    </div>
@endif

{{-- FORM CARD --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

    {{-- HEADER --}}
    <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
        <i class="ti ti-user-plus text-indigo-600 text-lg"></i>
        <span class="text-sm font-semibold text-slate-900">
            Enrollment Form
        </span>
    </div>

    {{-- BODY --}}
    <form action="{{ route('enrollments.store') }}" method="POST" class="p-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- STUDENT --}}
            <div>
                <label class="text-sm font-medium text-slate-700 mb-1 block">
                    Select Student
                </label>

                <select name="student_id"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500"
                        required>

                    <option value="">-- Select Student --</option>

                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->user->name }} ({{ $student->roll_number }})
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- COURSE --}}
            <div>
                <label class="text-sm font-medium text-slate-700 mb-1 block">
                    Select Course
                </label>

                <select name="course_id"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500"
                        required>

                    <option value="">-- Select Course --</option>

                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">
                            {{ $course->name }} ({{ $course->code }})
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        {{-- ACTIONS --}}
        <div class="flex items-center gap-3 mt-6">

            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                <i class="ti ti-check"></i>
                Enroll Student
            </button>

            <a href="{{ route('enrollments.index') }}"
               class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection