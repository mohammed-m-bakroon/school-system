<?php

use App\Http\Controllers\CertificateController;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;

// Public by its code, so anyone can check a certificate is real.
Route::get('/certificates/{code}', [CertificateController::class, 'show'])
    ->where('code', '[A-Za-z0-9-]{14}')
    ->middleware('throttle:60,1');

Route::fallback(function (Request $request) {
    if ($request->is('api/*')) {
        abort(404);
    }

    $response = response()->view('student');

    // The Vite dev server (npm run dev) serves scripts from another port and
    // needs a websocket, so the strict policy is only sent for built assets.
    if (! Vite::isRunningHot()) {
        $response->header('Content-Security-Policy', SecurityHeaders::studentSitePolicy());
    }

    return $response;
});
