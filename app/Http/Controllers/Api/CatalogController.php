<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\TeacherResource;
use App\Models\Course;
use App\Models\Teacher;
use App\Services\Contracts\ContactServiceInterface;
use App\Services\Contracts\CourseCatalogServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function courses(CourseCatalogServiceInterface $catalog): AnonymousResourceCollection
    {
        return CourseResource::collection($catalog->courses());
    }

    public function course(Course $course, CourseCatalogServiceInterface $catalog): CourseResource
    {
        return new CourseResource($catalog->course($course));
    }

    public function teachers(CourseCatalogServiceInterface $catalog): AnonymousResourceCollection
    {
        return TeacherResource::collection($catalog->teachers());
    }

    public function teacher(Teacher $teacher, CourseCatalogServiceInterface $catalog): TeacherResource
    {
        return new TeacherResource($catalog->teacher($teacher));
    }

    public function contact(StoreContactRequest $request, ContactServiceInterface $contacts): JsonResponse
    {
        $contacts->store($request->validated());

        return response()->json(['message' => __('Message received.')], 201);
    }
}
