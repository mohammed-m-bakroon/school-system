<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Lecture;
use App\Models\Teacher;
use App\Services\Contracts\LectureServiceInterface;

class LectureService implements LectureServiceInterface
{
    public function createForTeacher(Teacher $teacher, array $data): Lecture
    {
        $this->guardTeacher($teacher);

        $data['course_id'] = $teacher->course_id;

        return Lecture::query()->create($data);
    }

    public function updateForTeacher(Teacher $teacher, Lecture $lecture, array $data): Lecture
    {
        $this->guardTeacher($teacher);
        $this->guardLecture($teacher, $lecture);

        unset($data['course_id']);

        $lecture->update($data);

        return $lecture->refresh();
    }

    public function deleteForTeacher(Teacher $teacher, Lecture $lecture): void
    {
        $this->guardTeacher($teacher);
        $this->guardLecture($teacher, $lecture);

        $lecture->delete();
    }

    private function guardTeacher(Teacher $teacher): void
    {
        if (! $teacher->is_active || $teacher->course_id === null) {
            throw new SchoolException('Your account is not assigned to a course.');
        }
    }

    private function guardLecture(Teacher $teacher, Lecture $lecture): void
    {
        if ($lecture->course_id !== $teacher->course_id) {
            throw new SchoolException('You can only change lectures in your own course.', 403);
        }
    }
}
