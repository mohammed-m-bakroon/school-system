<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\CertificateIssued;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Certificates are given by the course's teacher, who decides when a
 * student has earned one. Watch progress is shown to help them decide but
 * does not issue anything by itself.
 */
class CertificateService
{
    /** Letters and digits that cannot be misread (no 0/O, 1/I/L). */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    public function find(Student $student, Course $course): ?Certificate
    {
        return Certificate::query()
            ->where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();
    }

    /** Gives the student a certificate for the course and emails them the link. */
    public function issue(Student $student, Course $course, ?Teacher $teacher = null): Certificate
    {
        if ($teacher && $teacher->course_id !== $course->id) {
            throw new SchoolException('You can only give certificates for your own course.', 403);
        }

        if (! $student->enrollments()->where('course_id', $course->id)->exists()) {
            throw new SchoolException('This student is not enrolled in this course.');
        }

        if ($this->find($student, $course)) {
            throw new SchoolException('This student already has a certificate for this course.');
        }

        try {
            $certificate = Certificate::query()->create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'issued_by_teacher_id' => $teacher?->id,
                'code' => $this->newCode(),
                'student_name' => $student->name,
                'course_title' => $course->title,
                'issued_at' => now(),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Clicked twice: the other request issued it.
            throw new SchoolException('This student already has a certificate for this course.');
        }

        $student->notify(new CertificateIssued($certificate));

        return $certificate;
    }

    /** Takes a certificate back. Its link stops working. */
    public function revoke(Certificate $certificate, ?Teacher $teacher = null): void
    {
        if ($teacher && $teacher->course_id !== $certificate->course_id) {
            throw new SchoolException('You can only give certificates for your own course.', 403);
        }

        $certificate->delete();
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
