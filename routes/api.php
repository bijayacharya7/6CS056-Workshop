<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('students', StudentController::class)->names('api.students');
    Route::apiResource('courses', CourseController::class)->names('api.courses');
});
