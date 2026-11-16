<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'bio' => $this->bio,
            'age' => $this->age,
            'gender' => $this->gender?->value,
            'photo_url' => $this->photoUrl(),
            // Every course the teacher teaches.
            'courses' => $this->whenLoaded('courses', fn () => $this->courses->map(fn ($course) => [
                'id' => $course->id,
                'title' => $course->title,
                'status' => $course->status?->value,
                'summary' => $course->summary,
            ])->values()),
        ];
    }
}
