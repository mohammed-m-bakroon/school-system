<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Auth\Authenticatable;

class CoursePolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function view(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Admin;
    }

    public function create(Authenticatable $user): bool
    {
        return $user instanceof Admin;
    }

    public function update(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Admin;
    }

    public function delete(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Admin;
    }

    public function viewLectures(Authenticatable $user, Course $course): bool
    {
        return $user instanceof Student
            && $user->enrollments()->where('course_id', $course->id)->exists();
    }

    public function enroll(Authenticatable $user, Course $course): Response
    {
        if (! $user instanceof Student) {
            return Response::deny();
        }

        if (! $user->hasVerifiedEmail()) {
            return Response::deny('Please verify your email address before enrolling.');
        }

        // Without this, a student could skip paying by calling the enroll API directly.
        return $course->requiresPayment()
            ? Response::deny('This course requires payment. Send your payment proof to enroll.')
            : Response::allow();
    }

    /** Sending a payment proof needs the same verified email as enrolling. */
    public function pay(Authenticatable $user, Course $course): Response
    {
        if (! $user instanceof Student) {
            return Response::deny();
        }

        return $user->hasVerifiedEmail()
            ? Response::allow()
            : Response::deny('Please verify your email address before paying for a course.');
    }
}
