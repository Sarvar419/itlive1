<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudenController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\MentorController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\LandingController;


Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/student/profile', [StudenController::class, 'profile']);
    Route::put('/student/profile', [StudenController::class, 'updateProfile']);
    Route::get('/student/courses', [StudenController::class, 'courses']);
    Route::get('/student/courses/{id}', [StudenController::class, 'courseDetail']);
});


Route::apiResource('students', StudenController::class);



Route::apiResource('teachers', TeacherController::class);


Route::prefix('mentor')->middleware('auth:sanctum')->group(function () {
    Route::get('/courses', [MentorController::class, 'courses']);
    Route::get('/courses/{id}/students', [MentorController::class, 'students']);
    Route::post('/courses/{id}/modules', [MentorController::class, 'addModule']);
    Route::post('/modules/{id}/lessons', [MentorController::class, 'addLesson']);
});



Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
    Route::post('/categories', [AdminController::class, 'createCategory']);
    Route::post('/mentors', [AdminController::class, 'createMentor']);
    Route::post('/courses', [AdminController::class, 'createCourse']);
    Route::post('/students/{id}/assign-course', [AdminController::class, 'assignCourse']);
    Route::get('/students/{id}/courses', [AdminController::class, 'studentCourses']);
});


Route::get('/courses', [LandingController::class, 'courses']);
Route::get('/courses/{id}', [LandingController::class, 'courseDetail']);
Route::get('/categories', [LandingController::class, 'categories']);
Route::get('/mentors', [LandingController::class, 'mentors']);
Route::get('/mentors/{id}', [LandingController::class, 'mentorDetail']);
Route::get('/landing', [LandingController::class, 'index']);
