@extends('layouts.app')

@section('content')

<div class="flex flex-wrap gap-3 mb-6">

    <a href="{{ route('attendance.bulk') }}"
       class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium">
        Bulk Attendance
    </a>

    <a href="{{ route('attendance.index') }}"
       class="px-4 py-2 rounded-lg bg-white border text-slate-700 text-sm font-medium">
        Attendance Records
    </a>

    <a href="{{ route('attendance.create') }}"
       class="px-4 py-2 rounded-lg bg-white border text-slate-700 text-sm font-medium">
        Manual Attendance
    </a>

</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Bulk Attendance (Pro)</h1>
        <p class="text-sm text-slate-500">Fast & smart attendance system for teachers</p>
    </div>

    {{-- FILTER --}}
    <div class="bg-white border rounded-xl p-5 mb-6 shadow-sm">

        <form method="GET" action="{{ route('attendance.bulk') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- COURSE --}}
            <div>
                <label class="text-sm font-medium text-slate-600">Course</label>
                <select name="course_id"
                        class="w-full mt-1 border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">Select Course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ request('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- DATE (AUTO TODAY) --}}
            <div>
                <label class="text-sm font-medium text-slate-600">Date</label>
                <input type="date"
                       name="attendance_date"
                       value="{{ request('attendance_date', date('Y-m-d')) }}"
                       class="w-full mt-1 border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
            </div>

            {{-- LOAD --}}
            <div class="flex items-end">
                <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">
                    Load Class
                </button>
            </div>

        </form>

    </div>

    {{-- STUDENTS --}}
    @if(isset($students) && count($students) > 0)

    <form method="POST" action="{{ route('attendance.bulk.store') }}">
        @csrf

      <input type="hidden" name="course_id" value="{{ request('course_id') }}">

<input type="hidden" name="attendance_date" value="{{ request('attendance_date') ?? now()->toDateString() }}">
        <div class="bg-white border rounded-xl shadow-sm overflow-hidden">


            {{-- TOP BAR --}}
            <div class="flex items-center justify-between px-5 py-4 border-b bg-slate-50">

                <h2 class="font-semibold text-slate-700">
                    Students ({{ count($students) }})
                </h2>

                <div class="flex gap-3 text-sm">

                    <button type="button"
                            onclick="markAll('present')"
                            class="text-green-600 hover:underline">
                        All Present
                    </button>

                    <button type="button"
                            onclick="markAll('absent')"
                            class="text-red-600 hover:underline">
                        All Absent
                    </button>

                    <button type="button"
                            onclick="markAll('late')"
                            class="text-yellow-600 hover:underline">
                        All Late
                    </button>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="text-left px-6 py-3">Student</th>
                            <th class="text-left px-6 py-3">Roll No</th>
                            <th class="text-left px-6 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @foreach($students as $student)

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $student->user->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $student->roll_number }}
                            </td>

                            <td class="px-6 py-4">

                                <select name="attendance[{{ $student->id }}]"
                                        class="status-select border rounded-lg px-2 py-1 focus:ring-2 focus:ring-indigo-500">

                                    <option value="present">Present</option>
                                    <option value="absent">Absent</option>
                                    <option value="late">Late</option>

                                </select>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- SAVE --}}
            <div class="p-4 border-t flex justify-end">

                <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                    Save Attendance
                </button>

            </div>

        </div>

    </form>

    @else

        <div class="bg-white border rounded-xl p-10 text-center text-slate-500">
            Select course to load students
        </div>

    @endif

</div>

{{-- JS --}}
<script>
function markAll(status) {
    document.querySelectorAll('.status-select').forEach(el => {
        el.value = status;
    });
}
</script>

@endsection