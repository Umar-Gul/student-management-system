@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <h1 class="text-2xl font-bold text-slate-800 mb-6">
        Results Analytics Dashboard
    </h1>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-slate-500">Total Results</p>
            <h2 class="text-2xl font-bold">{{ $totalResults }}</h2>
        </div>

        <div class="bg-green-50 border rounded-xl p-4">
            <p class="text-sm text-slate-500">Passed</p>
            <h2 class="text-2xl font-bold text-green-600">{{ $passed }}</h2>
        </div>

        <div class="bg-red-50 border rounded-xl p-4">
            <p class="text-sm text-slate-500">Failed</p>
            <h2 class="text-2xl font-bold text-red-600">{{ $failed }}</h2>
        </div>

        <div class="bg-blue-50 border rounded-xl p-4">
            <p class="text-sm text-slate-500">Average Score</p>
            <h2 class="text-2xl font-bold text-blue-600">
                {{ number_format($averageScore, 2) }}%
            </h2>
        </div>

    </div>

    {{-- HIGHEST SCORE --}}
    <div class="bg-white border rounded-xl p-4 mb-6">
        <p class="text-sm text-slate-500">Highest Score</p>
        <h2 class="text-3xl font-bold text-indigo-600">
            {{ number_format($highestScore, 2) }}%
        </h2>
    </div>

    {{-- GRADE DISTRIBUTION --}}
    <div class="bg-white border rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Grade Distribution</h2>

        <div class="space-y-3">

            @foreach($gradeDistribution as $grade => $count)

                <div class="flex justify-between items-center border-b pb-2">
                    <span class="font-medium">{{ $grade }}</span>
                    <span class="text-slate-600">{{ $count }}</span>
                </div>

            @endforeach

        </div>

    </div>

</div>

@endsection