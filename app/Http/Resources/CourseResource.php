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
            // Only on the signed-in student's own course list.
            'completed_lectures_count' => $this->when(
                isset($this->resource->completed_lectures_count),
                fn () => (int) $this->resource->completed_lectures_count,
            ),
            // Present on the student's own course list once it is issued.
            'certificate_url' => $this->when(
                $this->relationLoaded('certificates'),
                fn () => $this->certificates->first()?->url(),
            ),
            'teachers' => TeacherResource::collection($this->whenLoaded('teachers')),
        ];
    }
}
