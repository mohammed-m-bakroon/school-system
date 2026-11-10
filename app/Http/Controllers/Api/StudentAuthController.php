<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StudentLoginRequest;
use App\Http\Requests\Student\StudentProfileUpdateRequest;
use App\Http\Requests\Student\StudentRegisterRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\LectureResource;
use App\Http\Resources\StudentResource;
use App\Models\Course;
use App\Services\Contracts\CourseCatalogServiceInterface;
use App\Services\Contracts\EnrollmentServiceInterface;
use App\Services\Contracts\StudentAccountServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class StudentAuthController extends Controller
{
    public function register(
        StudentRegisterRequest $request,
        StudentAccountServiceInterface $accounts,
    ): JsonResponse {
        $student = $accounts->register($request->safe()->only([
            'name', 'email', 'password', 'phone', 'address', 'age', 'gender',
        ]));

        Auth::guard('student')->login($student);
        $request->session()->regenerate();

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201);
    }

    public function login(
        StudentLoginRequest $request,
        StudentAccountServiceInterface $accounts,
    ): StudentResource {
        $student = $accounts->authenticate(
            $request->string('email')->toString(),
            $request->string('password')->toString(),
        );

        Auth::guard('student')->login($student);
        $request->session()->regenerate();

        return new StudentResource($student);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Signed out.']);
    }

    public function me(Request $request): StudentResource
    {
        return new StudentResource($request->user('student'));
    }

    public function update(
        StudentProfileUpdateRequest $request,
        StudentAccountServiceInterface $accounts,
    ): StudentResource {
        $student = $accounts->update(
            $request->user('student'),
            $request->safe()->except(['photo', 'password_confirmation']),
            $request->file('photo'),
        );

        return new StudentResource($student);
    }

    public function courses(Request $request, CourseCatalogServiceInterface $catalog): JsonResponse
    {
        return CourseResource::collection(
            $catalog->enrolledCourses($request->user('student')->id)
        )->response();
    }

    public function enroll(
        Request $request,
        Course $course,
        EnrollmentServiceInterface $enrollments,
    ): JsonResponse {
        Gate::forUser($request->user('student'))->authorize('enroll', $course);

        $enrollment = $enrollments->enroll($request->user('student'), $course);

        return response()->json([
            'message' => 'Enrolled.',
            'enrollment_id' => $enrollment->id,
        ], 201);
    }

    public function lectures(
        Request $request,
        Course $course,
        CourseCatalogServiceInterface $catalog,
    ): JsonResponse {
        Gate::forUser($request->user('student'))->authorize('viewLectures', $course);

        return LectureResource::collection($catalog->lecturesFor($course))->response();
    }
}
