<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $allowedColumns = ['student_id', 'name', 'email', 'course'];
        $sort = in_array($request->query('sort'), $allowedColumns) ? $request->query('sort') : 'student_id';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $students = Student::orderBy($sort, $dir)->get();

        return view('homepage', ['students' => $students]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('edit', ['student' => $student]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required',
        ]);

        $student->student_id = $request->student_id;
        $student->name = $request->name;
        $student->email = $request->email;
        $student->course = $request->course;
        $student->save();

        return redirect('/')->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect('/')->with('success', 'Student deleted successfully!');
    }
}
