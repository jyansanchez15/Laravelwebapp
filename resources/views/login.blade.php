<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="auth-card">
        <h2>Student Login</h2>

        <!-- Shows an error message if login fails -->
        @if($errors->any())
            <div style="background-color: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-size: 14px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <!-- Changed from Email to Student ID -->
            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id" placeholder="e.g. 2026-00123" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <p class="auth-links">
            Don't have an account? <a href="{{ url('/register') }}">Register here</a><br>   
        </p>
    </div>

    <img src="{{ asset('css/images/Gta6LOGO.png') }}" alt="GTA VI Logo" class="bottom-right-img">

</body>
</html>