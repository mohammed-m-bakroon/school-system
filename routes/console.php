<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Needs the scheduler running every minute: `* * * * * php artisan schedule:run` (cron),
// or a Windows Task Scheduler task on XAMPP (see docs/backups.md).
Schedule::command('videos:clean-uploads')->daily();

// Backups: remove old ones, make tonight's, then check the newest is fresh (emails the admin if not).
Schedule::command('backup:clean')->dailyAt('01:30')->withoutOverlapping();
Schedule::command('backup:run')->dailyAt('02:00')->withoutOverlapping();
Schedule::command('backup:monitor')->dailyAt('09:00');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
