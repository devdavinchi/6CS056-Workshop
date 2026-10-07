<?php

use Illuminate\Support\Facades\Route;
use App\Models\Student;
use Illuminate\Http\Request;

// Default Laravel welcome page
Route::get('/', function () {
    return view('welcome');
});

// 1. Route to open the empty form page (Page 15)
Route::get("/student/create", function () {
    return view("student.create");
});

// 2. Route to process, validate, and REDIRECT (Page 19)
Route::post("/student", function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student = Student::create($validated);

    return redirect('/students')->with('success', "Student {$student->name} created successfully!");
});

// 3. New Route to display all students in a table list view grid (Page 18)
Route::get('/students', function () {
    $students = Student::all();
    return view('student.list', [
        'students' => $students
    ]);
});

// 4. View Individual Student Details Profile (Page 21)
Route::get('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);
    return view('student.detail', ['student' => $student]);
});

// 5. Open the Pre-filled Student Edit Form Interface (Page 24)
Route::get('/students/{id}/edit', function ($id) {
    $student = Student::findOrFail($id);
    return view('student.edit', ['student' => $student]);
});

// 6. Process the Form Edit Data Changes (Page 24)
Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email,' . $student->id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);
    return redirect('/students/' . $student->id)->with('success', 'Student updated successfully!');
});

// 7. Delete an Existing Student Profile (Page 28)
Route::delete('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);
    $student->delete();
    return redirect('/students')->with('success', 'Student deleted successfully!');
});
