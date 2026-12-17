
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// ==================================
// AUTHENTICATION ROUTES
// ==================================

// Guest routes (only for users who are not logged in)
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================
// PROTECTED ROUTES
// Login required to access
// ==================================

Route::middleware('auth')->group(function () {

    // ==================================
    // COURSE ROUTES
    // ==================================

    // Course search (must be before resource)
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course CRUD
    Route::resource('courses', CourseController::class);


    // ==================================
    // STUDENT ROUTES
    // ==================================

    // Student data API
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD
    Route::resource('students', StudentController::class);

});
