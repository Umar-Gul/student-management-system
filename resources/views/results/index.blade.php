@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Results</h1>
        <p class="text-sm text-slate-500">Student performance overview</p>
    </div>

    {{-- ADD BUTTON --}}
    <div class="mb-4">
        <a href="{{ route('results.create') }}"
           class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-4 py-2 rounded-lg">
            + Add Result
        </a>
    </div>

    {{-- TABLE --}}
    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">

        <table class="w-full text-sm">

            <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Student</th>
                    <th class="px-6 py-3 text-left">Course</th>
                    <th class="px-6 py-3 text-left">Marks</th>
                    <th class="px-6 py-3 text-left">Percentage</th>
                    <th class="px-6 py-3 text-left">Grade</th>
                    <th class="px-6 py-3 text-left">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @foreach($results as $result)

                <tr class="hover:bg-slate-50">

                    <td class="px-6 py-4 font-medium text-slate-800">
                        {{ $result->student->user->name }}
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        {{ $result->course->name }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $result->marks_obtained }} / {{ $result->total_marks }}
                    </td>

                    <td class="px-6 py-4">
                        {{ number_format($result->percentage, 2) }}%
                    </td>

                    <td class="px-6 py-4">

                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($result->grade == 'A+') bg-green-100 text-green-700
                            @elseif($result->grade == 'A') bg-green-50 text-green-600
                            @elseif($result->grade == 'B') bg-blue-100 text-blue-700
                            @elseif($result->grade == 'C') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700
                            @endif">

                            {{ $result->grade }}

                        </span>

                    </td>

                    {{-- ACTIONS --}}
                    <td class="px-6 py-4 flex gap-2">

                        {{-- EDIT --}}
                        <a href="{{ route('results.edit', $result->id) }}"
                           class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-xs rounded">
                            Edit
                        </a>

                        {{-- DELETE --}}
                        <form method="POST" action="{{ route('results.destroy', $result->id) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this result?')"
                                    class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white text-xs rounded">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection