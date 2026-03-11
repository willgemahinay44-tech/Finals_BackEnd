<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/enrollment-trends', [DashboardController::class, 'enrollmentTrends']);
    Route::get('/dashboard/course-distribution', [DashboardController::class, 'courseDistribution']);
    Route::get('/dashboard/attendance-patterns', [DashboardController::class, 'attendancePatterns']);

    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/courses', [CourseController::class, 'index']);
});

