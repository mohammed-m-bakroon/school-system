<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\StudentPasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/courses', [CatalogController::class, 'courses']);
Route::get('/courses/{course}', [CatalogController::class, 'course']);
Route::get('/teachers', [CatalogController::class, 'teachers']);
Route::get('/teachers/{teacher}', [CatalogController::class, 'teacher']);
Route::post('/contact', [CatalogController::class, 'contact'])->middleware('throttle:contact');

Route::prefix('student')->group(function () {
    Route::post('/register', [StudentAuthController::class, 'register'])->middleware('throttle:student-register');
    Route::post('/login', [StudentAuthController::class, 'login'])->middleware('throttle:student-login');
    Route::post('/forgot-password', [StudentPasswordController::class, 'forgot'])->middleware('throttle:student-password');
    Route::post('/reset-password', [StudentPasswordController::class, 'reset'])->middleware('throttle:student-password');

    Route::middleware('auth:student')->group(function () {
        Route::post('/logout', [StudentAuthController::class, 'logout']);
        Route::get('/me', [StudentAuthController::class, 'me']);
        Route::post('/me', [StudentAuthController::class, 'update']);
        Route::get('/courses', [StudentAuthController::class, 'courses']);
        Route::post('/courses/{course}/enroll', [StudentAuthController::class, 'enroll'])->middleware('throttle:enroll');
        Route::get('/courses/{course}/lectures', [StudentAuthController::class, 'lectures']);
    });
});
