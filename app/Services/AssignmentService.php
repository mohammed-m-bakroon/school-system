<?php

namespace App\Services;

use App\Exceptions\SchoolException;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Student;
use App\Models\Teacher;
use App\Notifications\AssignmentGraded;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssignmentService
{
    public function __construct(private AnnouncementService $announcements) {}

    /**
     * Saves a student's work. Sending again before it is graded replaces the
     * earlier file; after grading the submission is locked.
     */
    public function submit(Student $student, Assignment $assignment, UploadedFile $file, ?string $note): AssignmentSubmission
    {
        if (! $assignment->acceptsSubmissions()) {
            throw new SchoolException('The due date has passed. This assignment no longer accepts work.');
        }

        $existing = $assignment->submissions()->where('student_id', $student->id)->first();

        if ($existing?->isGraded()) {
            throw new SchoolException('Your work has already been graded and can no longer be changed.');
        }

        $disk = Storage::disk(Assignment::DISK);
        $path = $file->store("assignments/{$assignment->id}", Assignment::DISK);

        try {
            return DB::transaction(function () use ($student, $assignment, $file, $note, $path, $disk): AssignmentSubmission {
                // Locked so a grade given meanwhile cannot be overwritten by a resubmission.
                $submission = $assignment->submissions()->where('student_id', $student->id)->lockForUpdate()->first();

                if ($submission?->isGraded()) {
                    throw new SchoolException('Your work has already been graded and can no longer be changed.');
                }

                $values = [
                    'file_path' => $path,
                    'file_name' => Str::limit($file->getClientOriginalName(), 180, ''),
                    'mime_type' => $disk->mimeType($path) ?: $file->getMimeType(),
                    'size' => (int) $disk->size($path),
                    'note' => filled($note) ? $note : null,
                    'submitted_at' => now(),
                    'is_late' => $assignment->isPastDue(),
                ];

                if ($submission) {
                    $submission->update($values);

                    return $submission;
                }

                return $assignment->submissions()->create($values + ['student_id' => $student->id]);
            });
        } catch (SchoolException|UniqueConstraintViolationException $exception) {
            $disk->delete($path);

            // Two uploads at once from the same student (a double tap): the first one won.
            if ($exception instanceof UniqueConstraintViolationException) {
                throw new SchoolException('Your work was already received. Refresh the page to see it.', 409);
            }

            throw $exception;
        }
    }

    /** Records the teacher's score and feedback and emails the student. */
    public function grade(AssignmentSubmission $submission, int $score, ?string $feedback, ?Teacher $grader): AssignmentSubmission
    {
        $max = $submission->assignment->max_score;

        if ($score < 0 || $score > $max) {
            throw new SchoolException("The score must be between 0 and {$max}.");
        }

        $submission->update([
            'score' => $score,
            'feedback' => filled($feedback) ? $feedback : null,
            'graded_by' => $grader?->id,
            'graded_at' => now(),
        ]);

        $submission->student?->notify(new AssignmentGraded($submission));

        return $submission;
    }

    /** Opens a graded submission again so the student can send new work. */
    public function reopen(AssignmentSubmission $submission): AssignmentSubmission
    {
        $submission->update(['score' => null, 'feedback' => null, 'graded_by' => null, 'graded_at' => null]);

        return $submission;
    }

    /**
     * Posts "New assignment: …" to the course news and emails the enrolled
     * students. Returns how many students are emailed.
     */
    public function announce(Assignment $assignment): int
    {
        $teacher = $assignment->teacher;

        $announcement = Announcement::query()->create([
            'course_id' => $assignment->course_id,
            'title' => Str::limit('New assignment: '.$assignment->title, 160, ''),
            'body' => trim(
                ($assignment->instructions ? Str::limit($assignment->instructions, 500)."\n\n" : '')
                .'Open the course page to see the due date and send your work.'
            ),
            'author_type' => $teacher?->getMorphClass(),
            'author_id' => $teacher?->getKey(),
            'author_name' => $teacher?->name,
        ]);

        return $this->announcements->email($announcement);
    }
}
