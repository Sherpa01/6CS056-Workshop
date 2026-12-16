<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

// The "api." name prefix keeps these route names (api.students.index, ...)
// separate from the web routes (students.index, ...) so route() in the
// Blade views still points to the web pages.
Route::name('api.')->group(function () {
    Route::apiResource('students', StudentController::class);
    Route::apiResource('courses', CourseController::class);
});
