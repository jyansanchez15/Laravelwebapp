<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register Student</title>
    <!-- Replace 'style.css' with your actual CSS filename -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="auth-card">
        <h2>Register Student</h2>

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="e.g. John Smith" required>
            </div>
            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" placeholder="e.g. 2026-00123" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" id="course" name="course" placeholder="e.g. BS Information Technology" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Create a password" required>
            </div>

            <!-- Added Confirm Password field -->
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password" required>
            </div>

            <button type="submit" class="btn-submit">Register</button>
        </form>

        <p class="auth-links">
            Already have an account? <a href="{{ url('/login') }}">Login here</a><br>
            <a href="{{ url('/') }}">← Back to Registered Students</a>
        </p>
    </div>

    <img src="{{ asset('css/images/Gta6LOGO.png') }}" alt="GTA VI Logo" class="bottom-right-img">

</body>
</html>