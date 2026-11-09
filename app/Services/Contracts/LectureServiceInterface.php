<?php

namespace App\Services\Contracts;

use App\Models\Lecture;
use App\Models\Teacher;

interface LectureServiceInterface
{
    public function createForTeacher(Teacher $teacher, array $data): Lecture;

    public function updateForTeacher(Teacher $teacher, Lecture $lecture, array $data): Lecture;

    public function deleteForTeacher(Teacher $teacher, Lecture $lecture): void;
}
