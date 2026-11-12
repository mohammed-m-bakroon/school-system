<?php

namespace App\Notifications\Concerns;

use Illuminate\Bus\Queueable;

/**
 * Shared settings for every email the school sends. Emails go through the
 * queue (php artisan queue:work), so pages answer at once even when Gmail is
 * slow, and a failed send is retried instead of lost.
 */
trait QueuedEmail
{
    use Queueable;

    /** Gmail can refuse a send for a moment (rate limits, network): try again. */
    public int $tries = 4;

    /** @var list<int> seconds to wait before each retry */
    public array $backoff = [30, 120, 600];
}
