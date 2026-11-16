<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LectureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // The video ID / link is never listed here: the player gets it from
        // the playback endpoint, which checks enrollment each time.
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'photo_url' => $this->photoUrl(),
            'has_video' => $this->hasVideo(),
            'video_type' => $this->hasVideo() ? $this->video_type?->value : null,
            // Present when the lecture list was loaded for a student.
            $this->mergeWhen($this->relationLoaded('progress'), fn () => [
                'started' => $this->progress->first()?->started_at !== null,
                'completed' => $this->progress->first()?->completed_at !== null,
                'watched_percent' => (int) $this->progress->first()?->watched_percent,
                'resume_at' => (int) $this->progress->first()?->resumeAt(),
            ]),
        ];
    }
}
