<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Student;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LearningProgressController extends Controller
{
    /** Periodic report from the video player while the student watches. */
    public function watch(Request $request, Lecture $lecture): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        Gate::forUser($student)->authorize('viewLectures', $lecture->course);

        abort_unless($lecture->hasVideo(), 404, 'This lecture has no video yet.');

        $max = LectureProgress::MAX_DURATION_SECONDS;
        $data = $request->validate([
            'position' => ['required', 'integer', 'min:0', "max:{$max}"],
            'duration' => ['required', 'integer', 'min:1', "max:{$max}"],
            'segments' => ['present', 'array', 'max:500'],
            'segments.*' => ['integer', 'min:0', 'max:'.intdiv($max, LectureProgress::SEGMENT_SECONDS)],
        ]);

        $progress = LectureProgress::for($student, $lecture);
        $progress->recordWatch($data['position'], $data['duration'], $data['segments']);

        return response()->json(['data' => [
            'lecture_id' => $lecture->id,
            'position_seconds' => $progress->position_seconds,
            'watched_percent' => $progress->watched_percent,
            'completed' => $progress->completed_at !== null,
        ]]);
    }

    /** The lecture the student watched most recently and has not finished. */
    public function continueWatching(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        $progress = LectureProgress::query()
            ->where('student_id', $student->id)
            ->whereNotNull('last_watched_at')
            ->whereNull('completed_at')
            // Only courses the student can still open.
            ->whereHas('lecture.course.enrollments', fn ($query) => $query->where('student_id', $student->id))
            ->with('lecture.course:id,title')
            ->latest('last_watched_at')
            ->first();

        if (! $progress || ! $progress->lecture->hasVideo()) {
            return response()->json(['data' => null]);
        }

        return response()->json(['data' => [
            'course' => ['id' => $progress->lecture->course->id, 'title' => $progress->lecture->course->title],
            'lecture' => ['id' => $progress->lecture->id, 'title' => $progress->lecture->title],
            'position_seconds' => $progress->resumeAt(),
            'watched_percent' => $progress->watched_percent,
            'last_watched_at' => $progress->last_watched_at->toIso8601String(),
        ]]);
    }

    /** The certificate the teacher gave for this course, or null. */
    public function certificate(Request $request, Course $course, CertificateService $certificates): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        Gate::forUser($student)->authorize('viewLectures', $course);

        $certificate = $certificates->find($student, $course);

        return response()->json(['data' => $certificate === null ? null : [
            'code' => $certificate->code,
            'url' => $certificate->url(),
            'issued_at' => $certificate->issued_at->toIso8601String(),
        ]]);
    }
}
