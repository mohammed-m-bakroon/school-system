<?php

namespace App\Jobs;

use App\Models\Announcement;
use App\Notifications\NewAnnouncement;
use App\Services\AnnouncementService;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

/**
 * Emails an announcement to its students in the background, 200 at a time.
 * Each student's email is its own queued job, so one bad address does not
 * stop the others.
 */
class SendAnnouncementEmails implements ShouldQueueAfterCommit
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public Announcement $announcement) {}

    public function handle(AnnouncementService $announcements): void
    {
        $announcements->recipients($this->announcement)->chunkById(200, function ($students) {
            Notification::send($students, new NewAnnouncement($this->announcement));
        });
    }
}
