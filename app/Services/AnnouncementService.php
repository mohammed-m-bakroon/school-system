<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\Student;
use App\Notifications\NewAnnouncement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Notification;

class AnnouncementService
{
    /** Students who should receive this announcement. */
    public function recipients(Announcement $announcement): Builder
    {
        return Student::query()
            ->whereNotNull('email_verified_at')
            ->when($announcement->course_id !== null, fn (Builder $query) => $query->whereHas(
                'enrollments',
                fn (Builder $enrollments) => $enrollments->where('course_id', $announcement->course_id),
            ));
    }

    /** Emails the announcement once; returns how many students it went to. */
    public function email(Announcement $announcement): int
    {
        if ($announcement->emailed_at !== null) {
            return 0;
        }

        $announcement->update(['emailed_at' => now()]);
        $count = 0;

        $this->recipients($announcement)->chunkById(200, function ($students) use ($announcement, &$count) {
            Notification::send($students, new NewAnnouncement($announcement));
            $count += $students->count();
        });

        return $count;
    }
}
