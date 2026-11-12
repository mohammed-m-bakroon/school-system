<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StudentForgotPasswordRequest;
use App\Http\Requests\Student\StudentResetPasswordRequest;
use App\Models\Student;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentPasswordController extends Controller
{
    public function forgot(StudentForgotPasswordRequest $request): JsonResponse
    {
        Password::broker('students')->sendResetLink([
            'email' => Str::lower($request->string('email')->toString()),
        ]);

        // Always answer the same way so the endpoint cannot be used to find
        // out which emails have a student account.
        return response()->json([
            'message' => __('If an account exists for that email, a reset link has been sent.'),
        ]);
    }

    public function reset(StudentResetPasswordRequest $request): JsonResponse
    {
        $status = Password::broker('students')->reset(
            [
                'email' => Str::lower($request->string('email')->toString()),
                'password' => $request->string('password')->toString(),
                'token' => $request->string('token')->toString(),
            ],
            function (Student $student, string $password): void {
                $student->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($student));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => __('This reset link is invalid or has expired.'),
            ]);
        }

        return response()->json(['message' => __('Your password has been reset. You can now sign in.')]);
    }
}
