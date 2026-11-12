<?php

namespace App\Http\Controllers\Api;

use App\Enums\LectureVideoType;
use App\Http\Controllers\Controller;
use App\Models\Lecture;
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

        return response()->json(['data' => $data])->header('Cache-Control', 'no-store');
    }
}
