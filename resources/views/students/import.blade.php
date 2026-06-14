@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">📥 Import Students</h2>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            ⬅ Back
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Excel File</label>
                    <input type="file" name="file" class="form-control" required>
                </div>

                <button class="btn btn-primary">
                    🚀 Upload & Import
                </button>

            </form>

        </div>

    </div>

    <hr>

    <div class="card mt-4">

        <div class="card-body">

            <h5>Excel Format Example</h5>

            <pre>
name | email | password | roll_number | phone | gender | status
Ali  | ali@gmail.com | 123456 | 001 | 0300... | male | active
Sara | sara@gmail.com | 123456 | 002 | 0300... | female | active
            </pre>

        </div>

    </div>

</div>

@endsection