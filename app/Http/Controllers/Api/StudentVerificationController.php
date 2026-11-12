<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudentVerificationController extends Controller
{
    /**
     * The `signed` middleware has already checked the URL. The hash must still
     * match the current email, so an old link stops working after an email change.
     */
    public function verify(string $id, string $hash): RedirectResponse
    {
        $student = Student::query()->find($id);

        if (! $student || ! hash_equals(sha1($student->getEmailForVerification()), $hash)) {
            return redirect('/my-courses?verified=invalid');
        }

        if ($student->markEmailAsVerified()) {
            event(new Verified($student));
        }

        return redirect('/my-courses?verified=1');
    }

    public function resend(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        if (! $student->hasVerifiedEmail()) {
            $student->sendEmailVerificationNotification();
        }

        return response()->json(['message' => __('A new verification link has been sent to your email address.')]);
    }
}
