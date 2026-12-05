<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="auth-card">
        <h2>Edit Student</h2>

        <form action="{{ url('/students/' . $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ $student->name }}" required>
            </div>
            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" value="{{ $student->student_id }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ $student->email }}" required>
            </div>

            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" id="course" name="course" value="{{ $student->course }}" required>
            </div>

            <button type="submit" class="btn-submit">Update Student</button>
        </form>

        <p class="auth-links">
            <a href="{{ url('/') }}">← Cancel and go back</a>
        </p>
    </div>

        <img src="{{ asset('css/images/Gta6LOGO.png') }}" alt="GTA VI Logo" class="bottom-right-img">
</body>
</html>