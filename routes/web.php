<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Default Laravel welcome page
Route::get('/', function () {
    return view('welcome');
});

Route::resource('students', StudentController::class);