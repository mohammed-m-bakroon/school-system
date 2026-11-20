<?php

namespace App\Notifications;

use App\Models\AssignmentSubmission;
use App\Notifications\Concerns\QueuedEmail;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class AssignmentGraded extends Notification implements ShouldQueueAfterCommit
{
    use QueuedEmail;

    public function __construct(public AssignmentSubmission $submission) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $assignment = $this->submission->assignment;
        $url = rtrim((string) config('app.url'), '/')."/courses/{$assignment->course_id}";

        $mail = (new MailMessage)
            ->subject("Your grade: {$assignment->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your teacher has graded your work for **{$assignment->title}**.")
            ->line("Score: **{$this->submission->score} / {$assignment->max_score}**");

        if (filled($this->submission->feedback)) {
            $mail->line('Feedback: '.Str::limit($this->submission->feedback, 600));
        }

        return $mail->action('Open the course page', $url);
    }
}
