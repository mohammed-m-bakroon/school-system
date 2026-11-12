<?php

namespace App\Services;

use App\Jobs\SendAnnouncementEmails;
use App\Models\Announcement;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;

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

    /**
     * Queues the announcement email once (SendAnnouncementEmails does the
     * sending); returns how many students it is going to.
     */
    public function email(Announcement $announcement): int
    {
        if ($announcement->emailed_at !== null) {
            return 0;
        }

        $announcement->update(['emailed_at' => now()]);
        $count = $this->recipients($announcement)->count();

        if ($count > 0) {
            SendAnnouncementEmails::dispatch($announcement);
        }

        return $count;
    }
}
