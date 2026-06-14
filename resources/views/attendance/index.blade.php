@extends('layouts.app')

@section('content')

<div class="flex flex-wrap gap-3 mb-6">

    <a href="{{ route('attendance.bulk') }}"
       class="px-4 py-2 rounded-lg bg-white border text-slate-700 text-sm font-medium">
        Bulk Attendance
    </a>

    <a href="{{ route('attendance.index') }}"
       class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium">
        Attendance Records
    </a>

    <a href="{{ route('attendance.create') }}"
       class="px-4 py-2 rounded-lg bg-white border text-slate-700 text-sm font-medium">
        Manual Attendance
    </a>

</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">Attendance Records</h1>
            <p class="text-sm text-slate-500">Track student attendance efficiently</p>
        </div>

        <a href="{{ route('attendance.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Mark Attendance
        </a>

    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                {{-- HEAD --}}
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-left">Student</th>
                        <th class="px-6 py-4 text-left">Course</th>
                        <th class="px-6 py-4 text-left">Date</th>
                        <th class="px-6 py-4 text-left">Status</th>
                    </tr>
                </thead>

                {{-- BODY --}}
                <tbody class="divide-y divide-slate-100">

                @forelse($attendances as $attendance)

                    <tr class="hover:bg-slate-50 transition">

                        {{-- STUDENT --}}
                        <td class="px-6 py-4 font-medium text-slate-800">
                            {{ $attendance->student->user->name ?? 'N/A' }}
                        </td>

                        {{-- COURSE --}}
                        <td class="px-6 py-4 text-slate-600">
                            {{ $attendance->course->name ?? 'N/A' }}
                        </td>

                        {{-- DATE --}}
                        <td class="px-6 py-4 text-slate-600">
                            {{ \Carbon\Carbon::parse($attendance->date)->format('d M, Y') }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4">
                            @if($attendance->status == 'present')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    Present
                                </span>
                            @elseif($attendance->status == 'absent')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                    Absent
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                    Late
                                </span>
                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center py-10 text-slate-400">
                            No attendance records found
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $attendances->links() }}
    </div>

</div>

@endsection