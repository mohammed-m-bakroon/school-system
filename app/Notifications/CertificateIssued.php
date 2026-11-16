<?php

namespace App\Notifications;

use App\Models\Certificate;
use App\Notifications\Concerns\QueuedEmail;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateIssued extends Notification implements ShouldQueueAfterCommit
{
    use QueuedEmail;

    public function __construct(public Certificate $certificate) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Your certificate: {$this->certificate->course_title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Congratulations! Your teacher has given you a certificate of completion for {$this->certificate->course_title}.")
            ->line('You can open it, print it or save it as a PDF from this link. Anyone you share the link with can check that it is real.')
            ->action('Open your certificate', $this->certificate->url());
    }
}
