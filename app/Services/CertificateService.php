<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\LectureProgress;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;

class CertificateService
{
    /** Letters and digits that cannot be misread (no 0/O, 1/I/L). */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    public function hasCompleted(Student $student, Course $course): bool
    {
        $total = $course->lectures()->count();

        if ($total === 0) {
            return false;
        }

        $completed = LectureProgress::query()
            ->where('student_id', $student->id)
            ->whereNotNull('completed_at')
            ->whereHas('lecture', fn ($query) => $query->where('course_id', $course->id))
            ->count();

        return $completed >= $total;
    }

    /**
     * The student's certificate for the course, issued the first time they
     * ask after completing every lecture. Once issued it is kept, even if
     * the teacher adds lectures later.
     */
    public function issue(Student $student, Course $course): Certificate
    {
        $existing = $this->find($student, $course);

        if ($existing) {
            return $existing;
        }

        if (! $this->hasCompleted($student, $course)) {
            throw new SchoolException('Complete every lecture in the course to get your certificate.');
        }

        try {
            return Certificate::query()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'code' => $this->newCode(),
                'student_name' => $student->name,
                'course_title' => $course->title,
                'issued_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Two requests at once: the other one issued it.
            return $this->find($student, $course) ?? throw new SchoolException('Please try again.');
        }
    }

    private function find(Student $student, Course $course): ?Certificate
    {
        return Certificate::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();
    }

    /** For example "K7QM-4XPA-9RTD". */
    private function newCode(): string
    {
        do {
            $chars = '';
            for ($i = 0; $i < 12; $i++) {
                $chars .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
            $code = implode('-', str_split($chars, 4));
        } while (Certificate::query()->where('code', $code)->exists());

        return $code;
    }
}
