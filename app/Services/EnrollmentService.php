<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Exceptions\AlreadyEnrolledException;
use App\Exceptions\CourseNotEnrollableException;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Services\Contracts\EnrollmentServiceInterface;

class EnrollmentService implements EnrollmentServiceInterface
{
    public function enroll(Student $student, Course $course, bool $requireActive = true): Enrollment
    {
        if ($requireActive && $course->status !== CourseStatus::Active) {
            throw new CourseNotEnrollableException('Only active courses can be enrolled.');
        }

        $alreadyEnrolled = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            throw new AlreadyEnrolledException('You are already enrolled in this course.');
        }

        return Enrollment::query()->create([
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }
}
