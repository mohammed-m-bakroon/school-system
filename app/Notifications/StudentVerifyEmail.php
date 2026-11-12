<?php

namespace App\Notifications;

use App\Notifications\Concerns\QueuedEmail;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;

/** "Verify your email address" for students, sent through the queue. */
class StudentVerifyEmail extends VerifyEmail implements ShouldQueueAfterCommit
{
    use QueuedEmail;
}
