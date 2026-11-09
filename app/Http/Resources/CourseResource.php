<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'price' => $this->price,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'photo_url' => $this->photoUrl(),
            'lectures_count' => $this->whenCounted('lectures'),
            'teachers' => TeacherResource::collection($this->whenLoaded('teachers')),
        ];
    }
}
