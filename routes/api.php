<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Authentication routes (public)
Route::post('/auth/token', [AuthController::class, 'generateToken']);

// Public routes (Students and Courses - same as Project 1)
Route::apiResource('students', StudentController::class);
Route::apiResource('courses', CourseController::class);

// Protected routes (Enrollments - require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Enrollment management
    Route::apiResource('enrollments', EnrollmentController::class);
    
    // Get student's courses
    Route::get('/students/{id}/courses', [EnrollmentController::class, 'studentCourses']);
    
    // Logout
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});