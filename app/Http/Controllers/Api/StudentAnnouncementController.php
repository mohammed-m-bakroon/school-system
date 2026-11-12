<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentAnnouncementController extends Controller
{
    /** Latest news for the student; opening the list marks it all as read. */
    public function index(Request $request): JsonResponse
    {
        /** @var Student $student */
        $student = $request->user('student');
        $seenBefore = $student->announcements_seen_at;

        $announcements = Announcement::query()
            ->visibleTo($student)
            ->with('course:id,title')
            ->latest()
            ->limit(50)
            ->get();

        $student->forceFill(['announcements_seen_at' => now()])->save();

        return response()->json(['data' => $announcements->map(fn (Announcement $announcement): array => [
            'id' => $announcement->id,
            'title' => $announcement->title,
            'body' => $announcement->body,
            'course_id' => $announcement->course_id,
            'course_title' => $announcement->course?->title,
            'author_name' => $announcement->author_name,
            'created_at' => $announcement->created_at?->toIso8601String(),
            'is_new' => $seenBefore === null || $announcement->created_at->greaterThan($seenBefore),
        ])]);
    }
}
