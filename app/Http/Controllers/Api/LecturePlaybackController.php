<?php

namespace App\Http\Controllers\Api;

use App\Enums\LectureVideoType;
use App\Exceptions\SchoolException;
use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\LectureProgress;
use App\Models\Student;
use App\Services\VdoCipher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LecturePlaybackController extends Controller
{
    /**
     * Playback credentials for one lecture. Called each time the student
     * presses play, so access ends as soon as the enrollment does.
     */
    public function show(Request $request, Lecture $lecture, VdoCipher $vdo): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        Gate::forUser($student)->authorize('viewLectures', $lecture->course);

        abort_unless($lecture->hasVideo(), 404, 'This lecture has no video yet.');

        $data = match ($lecture->video_type) {
            LectureVideoType::VdoCipher => ['type' => 'vdocipher'] + $vdo->playbackFor($lecture->video_id, $student),
            LectureVideoType::Url => ['type' => 'url', 'embed_url' => Lecture::embedUrlFor($lecture->video_url)],
        };

        $progress = LectureProgress::for($student, $lecture);

        // last_watched_at starts the clock that limits how much a watch
        // report can add (see LectureProgress::recordWatch).
        $progress->update([
            'started_at' => $progress->started_at ?? now(),
            'last_watched_at' => now(),
        ]);

        $data['resume_at'] = $progress->resumeAt();

        return response()->json(['data' => $data])->header('Cache-Control', 'no-store');
    }

    /**
     * The student ticks a lecture without a video as done (or un-ticks it).
     * A lecture with a video is completed by watching it.
     */
    public function progress(Request $request, Lecture $lecture): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        Gate::forUser($student)->authorize('viewLectures', $lecture->course);

        if ($lecture->hasVideo()) {
            throw new SchoolException('This lecture is completed by watching its video.');
        }

        $completed = $request->validate(['completed' => ['required', 'boolean']])['completed'];

        $progress = LectureProgress::for($student, $lecture);
        $progress->update([
            'started_at' => $progress->started_at ?? now(),
            'completed_at' => $completed ? ($progress->completed_at ?? now()) : null,
        ]);

        return response()->json(['data' => [
            'lecture_id' => $lecture->id,
            'completed' => $progress->completed_at !== null,
        ]]);
    }
}
