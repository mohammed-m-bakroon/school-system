<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Course files and course news for enrolled students. */
class StudentMaterialController extends Controller
{
    /** Every file of the course; lecture_id is null for whole-course files. */
    public function index(Request $request, Course $course): JsonResponse
    {
        Gate::forUser($request->user('student'))->authorize('viewLectures', $course);

        $materials = CourseMaterial::query()
            ->where('course_id', $course->id)
            ->orderBy('sort')
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['data' => $materials->map(fn (CourseMaterial $material): array => [
            'id' => $material->id,
            'lecture_id' => $material->lecture_id,
            'title' => $material->title,
            'description' => $material->description,
            'file_name' => $material->file_name,
            'size' => $material->size,
            'extension' => strtolower(pathinfo($material->file_name, PATHINFO_EXTENSION)),
            'opens_in_browser' => $material->opensInBrowser(),
            'url' => url("/api/student/materials/{$material->id}/download"),
            'created_at' => $material->created_at?->toIso8601String(),
        ])]);
    }

    /** Streams the file, after checking the student is still enrolled. */
    public function download(Request $request, CourseMaterial $material): StreamedResponse
    {
        /** @var Student $student */
        $student = $request->user('student');

        Gate::forUser($student)->authorize('viewLectures', $material->course);

        $disk = Storage::disk(CourseMaterial::DISK);
        abort_unless($disk->exists($material->file_path), 404, 'This file is no longer available.');

        $disposition = $material->opensInBrowser() && ! $request->boolean('download') ? 'inline' : 'attachment';

        return $disk->response($material->file_path, $material->file_name, [
            'Content-Type' => $material->mime_type ?: 'application/octet-stream',
            // Files are private to enrolled students; never cache them on shared proxies.
            'Cache-Control' => 'private, max-age=0, no-store',
        ], $disposition);
    }

    /** The latest news of one course, for its course page. */
    public function announcements(Request $request, Course $course): JsonResponse
    {
        Gate::forUser($request->user('student'))->authorize('viewLectures', $course);

        $announcements = Announcement::query()
            ->where('course_id', $course->id)
            ->latest()
            ->limit(5)
            ->get();

        return response()->json(['data' => $announcements->map(fn (Announcement $announcement): array => [
            'id' => $announcement->id,
            'title' => $announcement->title,
            'body' => $announcement->body,
            'author_name' => $announcement->author_name,
            'created_at' => $announcement->created_at?->toIso8601String(),
        ])]);
    }
}
