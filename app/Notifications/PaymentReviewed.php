<?php

namespace App\Notifications;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReviewed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Payment $payment)
    {
        $this->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $course = $this->payment->course;
        $url = rtrim((string) config('app.url'), '/').'/courses/'.$course->id;

        if ($this->payment->status === PaymentStatus::Approved) {
            return (new MailMessage)
                ->subject("Payment approved: {$course->title}")
                ->greeting("Hello {$notifiable->name},")
                ->line("Your payment for {$course->title} has been approved and you are now enrolled.")
                ->action('Open the course', $url);
        }

        return (new MailMessage)
            ->subject("Payment not approved: {$course->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("We could not approve your payment for {$course->title}.")
            ->line('Reason: '.($this->payment->rejection_reason ?: 'not given'))
            ->line('You can send a new payment proof from the course page.')
            ->action('Open the course', $url);
    }
}
