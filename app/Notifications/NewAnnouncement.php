<?php

namespace App\Notifications;

use App\Models\Announcement;
use App\Notifications\Concerns\QueuedEmail;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewAnnouncement extends Notification implements ShouldQueueAfterCommit
{
    use QueuedEmail;

    public function __construct(public Announcement $announcement) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $where = $this->announcement->course?->title ?? config('app.name');

        return (new MailMessage)
            ->subject("{$where}: {$this->announcement->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("New announcement in {$where}:")
            ->line('**'.$this->announcement->title.'**')
            ->line(Str::limit($this->announcement->body, 600))
            ->action('Read it on the student portal', rtrim((string) config('app.url'), '/').'/announcements');
    }
}
