<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- TUS RUTAS DEBEN ESTAR AQUÍ ---
Route::apiResource('courses', CourseController::class);
Route::apiResource('students', StudentController::class);