<?php

namespace App\Services\Contracts;

use App\Models\Course;
use App\Models\Lecture;
use App\Models\Teacher;

interface LectureServiceInterface
{
    public function createForTeacher(Teacher $teacher, Course $course, array $data): Lecture;

    public function updateForTeacher(Teacher $teacher, Lecture $lecture, array $data): Lecture;

    public function deleteForTeacher(Teacher $teacher, Lecture $lecture): void;
}
