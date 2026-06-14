@extends('layouts.app')

@section('page-title', 'Course Details')

@section('content')

{{-- ── HEADER ── --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">{{ $course->name }}</h2>
        <p class="text-sm text-slate-500">Course details & enrollment management</p>
    </div>

    <a href="{{ route('courses.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
        ⬅ Back
    </a>
</div>

{{-- ── COURSE INFO ── --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 mb-6">

    <p class="text-sm text-slate-500 mb-2">Course Code</p>
    <p class="text-lg font-semibold text-slate-800 mb-4">{{ $course->code }}</p>

    <div class="flex items-center gap-2">
        <span class="text-sm text-slate-600">Status:</span>

        @if($course->status == 'active')
            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                Active
            </span>
        @else
            <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full bg-red-50 text-red-700 border border-red-200">
                Inactive
            </span>
        @endif
    </div>

</div>

{{-- ── ENROLL STUDENT ── --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 mb-6">

    <h5 class="text-sm font-semibold text-slate-800 mb-4">Enroll Student</h5>

    <form method="POST" action="{{ route('enrollments.store') }}">
        @csrf

        <input type="hidden" name="course_id" value="{{ $course->id }}">

        <div class="flex flex-col sm:flex-row gap-3">

            <select name="student_id"
                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    required>
                <option value="">-- Select Student --</option>

                @foreach($students as $student)
                    <option value="{{ $student->id }}">
                        {{ $student->user->name }} ({{ $student->roll_number }})
                    </option>
                @endforeach

            </select>

            <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Enroll
            </button>

        </div>
    </form>

</div>

{{-- ── ENROLLED STUDENTS ── --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

    <div class="px-5 py-4 border-b border-slate-100">
        <h5 class="text-sm font-semibold text-slate-800">Enrolled Students</h5>
    </div>

    <div class="overflow-x-auto">

        @if($course->students->count() > 0)

            <table class="w-full text-sm">

                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3">Name</th>
                        <th class="text-left px-4 py-3">Roll Number</th>
                        <th class="text-left px-4 py-3">Phone</th>
                        <th class="text-right px-4 py-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($course->students as $student)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-4 py-3 font-medium text-slate-800">
                            {{ $student->user->name }}
                        </td>

                        <td class="px-4 py-3 text-slate-600">
                            {{ $student->roll_number }}
                        </td>

                        <td class="px-4 py-3 text-slate-600">
                            {{ $student->phone ?? '-' }}
                        </td>

                        <td class="px-4 py-3 text-right">

                            <form method="POST"
                                  action="{{ route('enrollments.destroy', $student->pivot->id ?? $student->id) }}">

                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-1.5 text-xs font-semibold rounded-md bg-red-50 text-red-700 hover:bg-red-100 border border-red-100"
                                        onclick="return confirm('Remove student?')">
                                    Remove
                                </button>

                            </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="p-6 text-center text-slate-400">
                No students enrolled yet.
            </div>

        @endif

    </div>
</div>

@endsection