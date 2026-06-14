@extends('layouts.app')

@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Student Profile</h2>

        <a href="{{ route('students.edit', ['student' => $student->id]) }}"
           class="btn btn-primary">
            ✏️ Edit Student
        </a>
    </div>

    <div class="row">

        <!-- LEFT PROFILE CARD -->
        <div class="col-md-4">

            <div class="card shadow-sm text-center p-4">

                <!-- IMAGE -->
                @if($student->user->profile_image)
                    <img src="{{ asset('storage/' . $student->user->profile_image) }}"
                         class="rounded-circle mx-auto"
                         width="140"
                         height="140"
                         style="object-fit:cover; border:3px solid #eee;">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ $student->user->name }}"
                         class="rounded-circle mx-auto"
                         width="140"
                         height="140">
                @endif

                <!-- NAME -->
                <h4 class="mt-3 fw-bold">{{ $student->user->name }}</h4>
                <p class="text-muted mb-2">{{ $student->user->email }}</p>

                <!-- STATUS -->
                @if($student->status == 'active')
                    <span class="badge bg-success px-3 py-2">Active</span>
                @else
                    <span class="badge bg-danger px-3 py-2">Inactive</span>
                @endif

                <!-- TOTAL COURSES -->
                <div class="mt-3">
                    <span class="text-muted">Total Courses</span><br>
                    <span class="badge bg-dark fs-6">
                        {{ $student->courses->count() }}
                    </span>
                </div>

            </div>

        </div>

        <!-- RIGHT DETAILS -->
        <div class="col-md-8">

            <div class="card shadow-sm p-4">

                <h5 class="mb-4 fw-bold">Student Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Roll Number</label>
                        <div class="fw-bold">{{ $student->roll_number }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Phone</label>
                        <div class="fw-bold">{{ $student->phone ?? 'N/A' }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Gender</label>
                        <div class="fw-bold text-capitalize">{{ $student->gender }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Joined</label>
                        <div class="fw-bold">
                            {{ $student->created_at->format('d M Y') }}
                        </div>
                    </div>

                </div>

                <hr>

                <!-- ENROLLED COURSES -->
                <h5 class="fw-bold mb-3">📚 Enrolled Courses</h5>

                @if($student->courses->count() > 0)

                    <div class="row">

                        @foreach($student->courses as $course)
                            <div class="col-md-6 mb-3">

                                <div class="card border-0 shadow-sm p-3">

                                    <h6 class="fw-bold mb-1">
                                        {{ $course->name }}
                                    </h6>

                                    <small class="text-muted">
                                        Code: {{ $course->code }}
                                    </small>

                                    <div class="mt-2">
                                        <span class="badge bg-primary">
                                            Enrolled
                                        </span>
                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>

                @else

                    <div class="alert alert-warning">
                        No courses enrolled yet.
                    </div>

                @endif

                <hr>

                <!-- ACTION BUTTONS -->
                <div class="d-flex gap-2">

                    <a href="{{ route('students.index') }}"
                       class="btn btn-secondary">
                        ⬅ Back
                    </a>

                    <a href="{{ route('students.edit', ['student' => $student->id]) }}"
                       class="btn btn-primary">
                        ✏️ Edit
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection