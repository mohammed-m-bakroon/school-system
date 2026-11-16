<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Teacher;
use App\Services\Contracts\LectureServiceInterface;

class LectureService implements LectureServiceInterface
{
    public function createForTeacher(Teacher $teacher, Course $course, array $data): Lecture
    {
        $this->guardTeacher($teacher, $course->id);

        $data['course_id'] = $course->id;

        return Lecture::query()->create($data);
    }

    public function updateForTeacher(Teacher $teacher, Lecture $lecture, array $data): Lecture
    {
        $this->guardTeacher($teacher, $lecture->course_id);

        unset($data['course_id']);

        $lecture->update($data);

        return $lecture->refresh();
    }

    public function deleteForTeacher(Teacher $teacher, Lecture $lecture): void
    {
        $this->guardTeacher($teacher, $lecture->course_id);

        $lecture->delete();
    }

    private function guardTeacher(Teacher $teacher, ?int $courseId): void
    {
        if (! $teacher->is_active) {
            throw new SchoolException('Your account is not active.');
        }

        if (! $teacher->teaches($courseId)) {
            throw new SchoolException('You can only change lectures in your own courses.', 403);
        }
    }
}
