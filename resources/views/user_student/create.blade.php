<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
</head>
<body>

    <h2>Create Student (User + Profile)</h2>

    {{-- Session Error --}}
    @if(session('error'))
        <div style="color: red; margin-bottom: 15px;">
            <strong>Error:</strong> {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/user-student/store" enctype="multipart/form-data">
        @csrf

        <h3>User Info</h3>

        <input
            type="text"
            name="name"
            placeholder="Name"
            value="{{ old('name') }}"
        >
        <br><br>

        <input
            type="email"
            name="email"
            placeholder="Email"
            value="{{ old('email') }}"
        >
        <br><br>

        <input
            type="password"
            name="password"
            placeholder="Password"
        >
        <br><br>

        <h3>Student Info</h3>

        <input
            type="text"
            name="roll_number"
            placeholder="Roll Number"
            value="{{ old('roll_number') }}"
        >
        <br><br>

        <input
            type="text"
            name="phone"
            placeholder="Phone"
            value="{{ old('phone') }}"
        >
        <br><br>

        <select name="gender">
            <option value="">Select Gender</option>
            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                Male
            </option>
            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                Female
            </option>
            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>
                Other
            </option>
        </select>

        <br><br>

        <select name="status">
            <option value="">Select Status</option>
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                Active
            </option>
            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        <br><br>

        <h3>Profile Image</h3>

        <input type="file" name="profile_image">

        <br><br>

        <button type="submit">
            Create Student
        </button>
    </form>

</body>
</html>