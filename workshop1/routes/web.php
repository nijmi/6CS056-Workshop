
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;


// Home page
Route::get('/', function () {
    return view('welcome');
});


// ===============================
// COURSE ROUTES
// ===============================

// Course search (must be before resource)
Route::get('/courses/search', [CourseController::class, 'search'])
    ->name('courses.search');

// Course CRUD routes
Route::resource('courses', CourseController::class);


// ===============================
// STUDENT ROUTES
// ===============================

// Student data for Fetch API and pagination
Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');

// Student CRUD routes
Route::resource('students', StudentController::class);

