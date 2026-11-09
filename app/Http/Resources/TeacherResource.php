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
            'course' => $this->whenLoaded('course', fn () => [
                'id' => $this->course?->id,
                'title' => $this->course?->title,
                'status' => $this->course?->status?->value,
                'summary' => $this->course?->summary,
            ]),
        ];
    }
}
