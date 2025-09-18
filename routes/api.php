<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\LessonScheduleController;
use App\Http\Controllers\InformationController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::apiResource('admins', AdminController::class);
    Route::apiResource('teachers', TeacherController::class);
    Route::apiResource('students', StudentController::class);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('kelas', KelasController::class);
    Route::apiResource('majors', MajorController::class);
    Route::apiResource('school-years', SchoolYearController::class);
    Route::apiResource('subjects', SubjectController::class);
    Route::apiResource('lesson-schedules', LessonScheduleController::class);
    Route::apiResource('information', InformationController::class);

    Route::get('/teacher/class-students', [TeacherController::class, 'getClassStudents']);
});
