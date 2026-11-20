<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Student;
use App\Services\AssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Homework for enrolled students: see it, send work, read the grade. */
class StudentAssignmentController extends Controller
{
    public function __construct(private readonly AssignmentService $assignments) {}

    public function index(Request $request, Course $course): JsonResponse
    {
        $student = $this->student($request);
        Gate::forUser($student)->authorize('viewLectures', $course);

        $assignments = $course->assignments()
            ->published()
            ->with(['lecture:id,title', 'submissions' => fn ($query) => $query->where('student_id', $student->id)])
            // Soonest due first; homework without a due date last.
            ->orderByRaw('due_at is null')
            ->orderBy('due_at')
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['data' => $assignments->map(fn (Assignment $assignment): array => $this->present(
            $assignment,
            $assignment->submissions->first(),
        ))]);
    }

    public function submit(Request $request, Assignment $assignment): JsonResponse
    {
        $student = $this->student($request);
        $this->authorizeFor($student, $assignment);

        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:'.implode(',', AssignmentSubmission::ACCEPTED_EXTENSIONS), 'max:'.AssignmentSubmission::MAX_KB],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission = $this->assignments->submit($student, $assignment, $data['file'], $data['note'] ?? null);

        return response()->json([
            'message' => __('Your work was sent to your teacher.'),
            'data' => $this->present($assignment, $submission),
        ], 201);
    }

    /** The teacher's worksheet for this assignment. */
    public function attachment(Request $request, Assignment $assignment): StreamedResponse
    {
        $this->authorizeFor($this->student($request), $assignment);
        abort_if(blank($assignment->attachment_path), 404);

        return $this->stream($request, $assignment->attachment_path, (string) $assignment->attachment_name);
    }

    /** The student's own submitted file. */
    public function file(Request $request, Assignment $assignment): StreamedResponse
    {
        $student = $this->student($request);
        $this->authorizeFor($student, $assignment);

        $submission = $assignment->submissions()->where('student_id', $student->id)->firstOrFail();

        return $this->stream($request, $submission->file_path, $submission->file_name, $submission->mime_type);
    }

    private function present(Assignment $assignment, ?AssignmentSubmission $submission): array
    {
        $base = url("/api/student/assignments/{$assignment->id}");

        return [
            'id' => $assignment->id,
            'title' => $assignment->title,
            'instructions' => $assignment->instructions,
            'lecture_title' => $assignment->lecture?->title,
            'due_at' => $assignment->due_at?->toIso8601String(),
            'is_past_due' => $assignment->isPastDue(),
            'allow_late' => $assignment->allow_late,
            'max_score' => $assignment->max_score,
            'attachment' => $assignment->attachment_path ? [
                'name' => $assignment->attachment_name,
                'url' => "{$base}/attachment",
            ] : null,
            'can_submit' => $assignment->acceptsSubmissions() && ! $submission?->isGraded(),
            'submission' => $submission ? [
                'file_name' => $submission->file_name,
                'size' => $submission->size,
                'url' => "{$base}/submission/file",
                'note' => $submission->note,
                'submitted_at' => $submission->submitted_at?->toIso8601String(),
                'is_late' => $submission->is_late,
                'is_graded' => $submission->isGraded(),
                'score' => $submission->isGraded() ? $submission->score : null,
                'feedback' => $submission->isGraded() ? $submission->feedback : null,
                'graded_at' => $submission->graded_at?->toIso8601String(),
            ] : null,
        ];
    }

    private function authorizeFor(Student $student, Assignment $assignment): void
    {
        Gate::forUser($student)->authorize('viewLectures', $assignment->course);
        // Drafts are invisible to students.
        abort_unless($assignment->is_published, 404);
    }

    private function stream(Request $request, string $path, string $name, ?string $mime = null): StreamedResponse
    {
        $disk = Storage::disk(Assignment::DISK);
        abort_unless($disk->exists($path), 404, 'This file is no longer available.');

        $mime ??= $disk->mimeType($path) ?: 'application/octet-stream';
        $inline = in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true) && ! $request->boolean('download');

        return $disk->response($path, $name, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=0, no-store',
        ], $inline ? 'inline' : 'attachment');
    }

    private function student(Request $request): Student
    {
        /** @var Student */
        return $request->user('student');
    }
}
