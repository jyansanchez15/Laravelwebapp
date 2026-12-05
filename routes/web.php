<?php

use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// 1. Show Registered Students Table
Route::get('/', [StudentController::class, 'index']);

// 2. Show Login & Register Pages
Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

// 3. Register a New Student
Route::post('/register', function (Request $request) {
    $request->validate([
        'student_id' => 'required|unique:students,student_id',
        'name' => 'required',
        'email' => 'required|email|unique:students,email',
        'course' => 'required',
        'password' => 'required|confirmed',
    ]);

    DB::table('students')->insert([
        'student_id' => $request->student_id,
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course,
        'password' => Hash::make($request->password),
    ]);

    return redirect('/login')->with('success', 'Registration successful! Please log in.');
});

// 4. Handle Login using Student ID
Route::post('/login', function (Request $request) {
    $student = DB::table('students')->where('student_id', $request->student_id)->first();

    if ($student && Hash::check($request->password, $student->password)) {
        session(['user_name' => $student->name]);
        return redirect('/')->with('success', 'Logged in successfully!');
    }

    return back()->withErrors(['student_id' => 'Invalid Student ID or password.']);
});

// 5. Logout
Route::get('/logout', function () {
    session()->forget('user_name');
    return redirect('/');
});

// 6. Student Edit, Update, and Delete (Handled by StudentController)
Route::get('/students/{student}/edit', [StudentController::class, 'edit']);
Route::put('/students/{student}', [StudentController::class, 'update']);
Route::delete('/students/{student}', [StudentController::class, 'destroy']);
