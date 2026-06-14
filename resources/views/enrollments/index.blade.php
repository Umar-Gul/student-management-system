@extends('layouts.app')

@section('page-title', 'Enrollments')

@section('content')

{{-- ── HEADER ── --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">

    <div>
        <h2 class="text-xl font-bold text-slate-900">Enrollments</h2>
        <p class="text-sm text-slate-500">Manage student course enrollments</p>
    </div>

    <a href="{{ route('enrollments.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
        + Enroll Student
    </a>

</div>

{{-- ── FLASH MESSAGE ── --}}
@if(session('success'))
    <div class="mb-5 flex items-center gap-2 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
        <i class="ti ti-circle-check text-lg"></i>
        {{ session('success') }}
    </div>
@endif

{{-- ── TABLE CARD ── --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

    {{-- Header --}}
    <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
        <i class="ti ti-clipboard-list text-indigo-600 text-lg"></i>
        <span class="font-semibold text-slate-800 text-sm">All Enrollments</span>

        <span class="ml-2 text-xs font-semibold px-2 py-0.5 bg-indigo-50 text-indigo-600 rounded-full">
            {{ count($enrollments) }}
        </span>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="text-left px-4 py-3">#</th>
                    <th class="text-left px-4 py-3">Student</th>
                    <th class="text-left px-4 py-3">Roll No</th>
                    <th class="text-left px-4 py-3">Course</th>
                    <th class="text-left px-4 py-3">Code</th>
                    <th class="text-right px-4 py-3">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($enrollments as $enrollment)

                <tr class="hover:bg-slate-50 transition">

                    {{-- ID --}}
                    <td class="px-4 py-3 text-slate-600">
                        <span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded">
                            #{{ str_pad($enrollment->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>

                    {{-- Student --}}
                    <td class="px-4 py-3 font-medium text-slate-800">
                        {{ $enrollment->student->user->name }}
                    </td>

                    {{-- Roll No --}}
                    <td class="px-4 py-3 text-slate-600">
                        {{ $enrollment->student->roll_number }}
                    </td>

                    {{-- Course --}}
                    <td class="px-4 py-3 font-medium text-slate-700">
                        {{ $enrollment->course->name }}
                    </td>

                    {{-- Code --}}
                    <td class="px-4 py-3">
                        <span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded text-slate-600">
                            {{ $enrollment->course->code }}
                        </span>
                    </td>

                    {{-- Action --}}
                    <td class="px-4 py-3 text-right">

                        <form action="{{ route('enrollments.destroy', $enrollment->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this enrollment?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-3 py-1.5 text-xs font-semibold rounded-md bg-red-50 text-red-700 hover:bg-red-100 border border-red-100 transition">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center py-16 text-slate-400">
                        <i class="ti ti-clipboard-off text-4xl block mb-2 opacity-40"></i>
                        No enrollments found
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection