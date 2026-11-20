<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\LearningProgressController;
use App\Http\Controllers\Api\LecturePlaybackController;
use App\Http\Controllers\Api\StudentAnnouncementController;
use App\Http\Controllers\Api\StudentAssignmentController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\StudentChatController;
use App\Http\Controllers\Api\StudentGradesController;
use App\Http\Controllers\Api\StudentMaterialController;
use App\Http\Controllers\Api\StudentPasswordController;
use App\Http\Controllers\Api\StudentPaymentController;
use App\Http\Controllers\Api\StudentQuizController;
use App\Http\Controllers\Api\StudentVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/courses', [CatalogController::class, 'courses']);
Route::get('/courses/{course}', [CatalogController::class, 'course']);
Route::get('/teachers', [CatalogController::class, 'teachers']);
Route::get('/payment-methods', [StudentPaymentController::class, 'methods']);
Route::get('/teachers/{teacher}', [CatalogController::class, 'teacher']);
Route::post('/contact', [CatalogController::class, 'contact'])->middleware('throttle:contact');

Route::prefix('student')->group(function () {
    Route::post('/register', [StudentAuthController::class, 'register'])->middleware('throttle:student-register');
    Route::post('/login', [StudentAuthController::class, 'login'])->middleware('throttle:student-login');
    Route::post('/forgot-password', [StudentPasswordController::class, 'forgot'])->middleware('throttle:student-password');
    Route::post('/reset-password', [StudentPasswordController::class, 'reset'])->middleware('throttle:student-password');

    // Link from the verification email. It is signed and works without being
    // signed in, because students often open it in a different browser.
    Route::get('/email/verify/{id}/{hash}', [StudentVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:student-verification'])
        ->name('verification.verify');

    // `auth.session` signs a session out once the student's password changes
    // (after a reset or a change from another device).
    Route::middleware(['auth:student', 'auth.session'])->group(function () {
        Route::post('/email/verification-notification', [StudentVerificationController::class, 'resend'])
            ->middleware('throttle:student-verification');
        Route::post('/logout', [StudentAuthController::class, 'logout']);
        Route::get('/me', [StudentAuthController::class, 'me']);
        Route::post('/me', [StudentAuthController::class, 'update']);
        Route::get('/courses', [StudentAuthController::class, 'courses']);
        Route::post('/courses/{course}/enroll', [StudentAuthController::class, 'enroll'])->middleware('throttle:enroll');
        Route::get('/courses/{course}/lectures', [StudentAuthController::class, 'lectures']);
        Route::get('/announcements', [StudentAnnouncementController::class, 'index']);
        // Course files (book, lecture slides) and the course's own news.
        Route::get('/courses/{course}/materials', [StudentMaterialController::class, 'index']);
        Route::get('/courses/{course}/announcements', [StudentMaterialController::class, 'announcements']);
        Route::get('/materials/{material}/download', [StudentMaterialController::class, 'download'])->middleware('throttle:60,1');
        // Private chat with teachers. The open chat polls every few seconds.
        Route::get('/chats', [StudentChatController::class, 'index']);
        Route::get('/chats/unread', [StudentChatController::class, 'unread']);
        Route::get('/chats/{teacher}', [StudentChatController::class, 'show'])->middleware('throttle:chat-read');
        Route::post('/chats/{teacher}', [StudentChatController::class, 'store'])->middleware('throttle:chat-send');
        // Homework: the student sends a photo or PDF of their work; the teacher grades it.
        Route::get('/courses/{course}/assignments', [StudentAssignmentController::class, 'index']);
        Route::post('/assignments/{assignment}/submission', [StudentAssignmentController::class, 'submit'])->middleware('throttle:assignments');
        Route::get('/assignments/{assignment}/attachment', [StudentAssignmentController::class, 'attachment'])->middleware('throttle:60,1');
        Route::get('/assignments/{assignment}/submission/file', [StudentAssignmentController::class, 'file'])->middleware('throttle:60,1');
        Route::get('/courses/{course}/quizzes', [StudentQuizController::class, 'index']);
        Route::post('/quizzes/{quiz}/attempts', [StudentQuizController::class, 'start'])->middleware('throttle:quiz');
        Route::get('/quiz-attempts/{attempt}', [StudentQuizController::class, 'show']);
        Route::post('/quiz-attempts/{attempt}/submit', [StudentQuizController::class, 'submit'])->middleware('throttle:quiz');
        Route::get('/payments', [StudentPaymentController::class, 'index']);
        Route::post('/courses/{course}/payments', [StudentPaymentController::class, 'store'])->middleware('throttle:payments');
        Route::get('/lectures/{lecture}/playback', [LecturePlaybackController::class, 'show'])
            ->middleware('throttle:lecture-playback');
        Route::post('/lectures/{lecture}/progress', [LecturePlaybackController::class, 'progress'])
            ->middleware('throttle:lecture-playback');
        Route::post('/lectures/{lecture}/watch', [LearningProgressController::class, 'watch'])
            ->middleware('throttle:lecture-watch');
        Route::get('/continue-watching', [LearningProgressController::class, 'continueWatching']);
        Route::get('/courses/{course}/certificate', [LearningProgressController::class, 'certificate']);
        // Lectures, quiz and assignment results in every enrolled course.
        Route::get('/grades', StudentGradesController::class);
    });
});
