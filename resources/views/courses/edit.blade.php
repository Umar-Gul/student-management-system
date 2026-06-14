@extends('layouts.app')

@section('page-title', 'Edit Course')

@section('content')

{{-- ── HEADER ── --}}
<div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-6">

    <div>
        <h2 class="text-xl font-bold text-slate-900">✏️ Edit Course</h2>
        <p class="text-sm text-slate-500">Update course information</p>
    </div>

    <a href="{{ route('courses.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
        ⬅ Back
    </a>

</div>

{{-- ── ERROR MESSAGES ── --}}
@if($errors->any())
    <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- ── FORM CARD ── --}}
<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

    <div class="px-5 py-4 border-b border-slate-100">
        <h3 class="text-sm font-semibold text-slate-800">Course Details</h3>
    </div>

    <form action="{{ route('courses.update', $course->id) }}" method="POST" class="p-5 space-y-5">
        @csrf
        @method('PUT')

        {{-- Course Name --}}
        <div>
            <label class="text-sm font-medium text-slate-700">Course Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $course->name) }}"
                   required
                   class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
        </div>

        {{-- Course Code --}}
        <div>
            <label class="text-sm font-medium text-slate-700">Course Code</label>
            <input type="text"
                   name="code"
                   value="{{ old('code', $course->code) }}"
                   required
                   class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
        </div>

        {{-- Credit Hours --}}
        <div>
            <label class="text-sm font-medium text-slate-700">Credit Hours</label>
            <input type="number"
                   name="credit_hours"
                   value="{{ old('credit_hours', $course->credit_hours) }}"
                   class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
        </div>

        {{-- Status --}}
        <div>
            <label class="text-sm font-medium text-slate-700">Status</label>

            <select name="status"
                    class="w-full mt-1 px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">

                <option value="active" {{ $course->status == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="inactive" {{ $course->status == 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>
        </div>

        {{-- BUTTONS --}}
        <div class="flex items-center gap-3 pt-2">

            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                💾 Update Course
            </button>

            <a href="{{ route('courses.index') }}"
               class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection