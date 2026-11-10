<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Exceptions\AlreadyEnrolledException;
use App\Exceptions\CourseNotEnrollableException;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Services\Contracts\EnrollmentServiceInterface;
use Illuminate\Database\UniqueConstraintViolationException;

class EnrollmentService implements EnrollmentServiceInterface
{
    public function enroll(Student $student, Course $course, bool $requireActive = true): Enrollment
    {
        if ($requireActive && $course->status !== CourseStatus::Active) {
            throw new CourseNotEnrollableException('Only active courses can be enrolled.');
        }

        // The unique (student_id, course_id) index is the single source of truth,
        // so two simultaneous requests (e.g. a double click) cannot both succeed.
        try {
            return Enrollment::query()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw new AlreadyEnrolledException('You are already enrolled in this course.');
        }
    }
}
