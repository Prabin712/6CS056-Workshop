<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Public home page
Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Student data route (before resource route)
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD routes
    Route::resource('students', StudentController::class);

    // Course search route (before resource route)
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course CRUD routes
    Route::resource('courses', CourseController::class);

});
