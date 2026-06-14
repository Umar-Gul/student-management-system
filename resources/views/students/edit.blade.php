@extends('layouts.app')

@section('content')

<h2>Edit Student</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.update', $student->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <!-- NAME -->
    <div class="mb-3">
        <label>Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ $student->user->name }}">
    </div>

    <!-- EMAIL -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ $student->user->email }}">
    </div>

    <!-- ROLL NUMBER -->
    <div class="mb-3">
        <label>Roll Number</label>
        <input type="text"
               name="roll_number"
               class="form-control"
               value="{{ $student->roll_number }}">
    </div>

    <!-- PHONE -->
    <div class="mb-3">
        <label>Phone</label>
        <input type="text"
               name="phone"
               class="form-control"
               value="{{ $student->phone }}">
    </div>

    <!-- GENDER -->
    <div class="mb-3">
        <label>Gender</label>
        <select name="gender" class="form-control">
            <option value="male" {{ $student->gender == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ $student->gender == 'female' ? 'selected' : '' }}>Female</option>
            <option value="other" {{ $student->gender == 'other' ? 'selected' : '' }}>Other</option>
        </select>
    </div>

    <!-- STATUS -->
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <!-- CURRENT IMAGE -->
    @if($student->user->profile_image)
        <div class="mb-3">
            <label>Current Profile Image</label><br>

            <img src="{{ asset('storage/' . $student->user->profile_image) }}"
                 width="120"
                 height="120"
                 style="border-radius:50%; object-fit:cover;">
        </div>
    @endif

    <!-- NEW IMAGE -->
    <div class="mb-3">
        <label>Change Profile Image</label>
        <input type="file"
               name="profile_image"
               class="form-control">

        <small>Leave empty if you don't want to change image</small>
    </div>

    <button type="submit" class="btn btn-primary">
        Update Student
    </button>

</form>

@endsection