<?php

namespace App\Services\Contracts;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;

interface EnrollmentServiceInterface
{
    public function enroll(Student $student, Course $course, bool $requireActive = true): Enrollment;
}
