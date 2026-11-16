<?php

namespace App\Http\Resources;

use App\Models\Announcement;
use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified' => $this->hasVerifiedEmail(),
            'phone' => $this->phone,
            'address' => $this->address,
            'age' => $this->age,
            'gender' => $this->gender?->value,
            'photo_url' => $this->photoUrl(),
            'unread_announcements' => Announcement::query()
                ->visibleTo($this->resource)
                ->when($this->announcements_seen_at, fn ($query, $seen) => $query->where('created_at', '>', $seen))
                ->count(),
            'unread_messages' => app(ChatService::class)->unreadForStudent($this->resource),
        ];
    }
}
