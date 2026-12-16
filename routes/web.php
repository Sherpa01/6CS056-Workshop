<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public home page: logged-in users go to their courses, guests to the login page
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('courses.index')
        : redirect()->route('login');
});

// Only for visitors who are not logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Only for logged-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // These two must come before the resource routes, otherwise
    // /courses/search would match /courses/{course} and
    // /students/data would match /students/{student}
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});
