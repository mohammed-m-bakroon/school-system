<?php

use Spatie\Backup\Notifications\Notifiable;
use Spatie\Backup\Notifications\Notifications\BackupHasFailedNotification;
use Spatie\Backup\Notifications\Notifications\BackupWasSuccessfulNotification;
use Spatie\Backup\Notifications\Notifications\CleanupHasFailedNotification;
use Spatie\Backup\Notifications\Notifications\CleanupWasSuccessfulNotification;
use Spatie\Backup\Notifications\Notifications\HealthyBackupWasFoundNotification;
use Spatie\Backup\Notifications\Notifications\UnhealthyBackupWasFoundNotification;
use Spatie\Backup\Tasks\Cleanup\Strategies\DefaultStrategy;
use Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumAgeInDays;
use Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumStorageInMegabytes;
use Spatie\DbDumper\Compressors\GzipCompressor;

/*
| Daily backups of the database and the uploaded files (spatie/laravel-backup).
| Lecture videos live on VdoCipher, so they are not part of the backup.
| How to set it up and restore it: docs/backups.md
*/

// Native separators: the zip paths are only made relative when they share relative_path's separators (Windows).
$app = fn (string $path = ''): string => storage_path('app'.($path === '' ? '' : DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $path)));

$disks = array_values(array_filter(array_map('trim', explode(',', env('BACKUP_DISKS', 'backups')))));

return [

    'backup' => [

        'name' => env('BACKUP_NAME', 'school-system'),

        'source' => [
            'files' => [
                // Receipts, course materials, assignment submissions (private) and photos/logos (public).
                'include' => [
                    $app('private'),
                    $app('public'),
                ],

                // Temporary upload pieces are not worth keeping.
                'exclude' => [
                    $app('private/livewire-tmp'),
                    $app('private/video-uploads'),
                ],

                'follow_links' => false,
                'ignore_unreadable_directories' => true,
                // Paths inside the zip start at storage/app (private/..., public/...).
                'relative_path' => $app(),
            ],

            'databases' => [
                env('DB_CONNECTION', 'mysql'),
            ],
        ],

        'database_dump_compressor' => GzipCompressor::class,
        'database_dump_file_timestamp_format' => null,
        'database_dump_filename_base' => 'database',
        'database_dump_file_extension' => '',

        'destination' => [
            'compression_method' => ZipArchive::CM_DEFAULT,
            'compression_level' => 9,
            'filename_prefix' => '',
            // Comma-separated in BACKUP_DISKS, e.g. "backups,backup-remote".
            'disks' => $disks,
        ],

        'temporary_directory' => storage_path('app/backup-temp'),

        // The zip holds students' personal data: always set a password in production.
        'password' => env('BACKUP_ARCHIVE_PASSWORD'),
        'encryption' => 'default',

        'tries' => 2,
        'retry_delay' => 60,
    ],

    'notifications' => [
        // Only bad news is sent; a quiet inbox means backups are working.
        'notifications' => [
            BackupHasFailedNotification::class => ['mail'],
            UnhealthyBackupWasFoundNotification::class => ['mail'],
            CleanupHasFailedNotification::class => ['mail'],
            BackupWasSuccessfulNotification::class => [],
            HealthyBackupWasFoundNotification::class => [],
            CleanupWasSuccessfulNotification::class => [],
        ],

        'notifiable' => Notifiable::class,

        'mail' => [
            'to' => env('BACKUP_NOTIFY_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@example.com')),

            'from' => [
                'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                'name' => env('MAIL_FROM_NAME', 'Example'),
            ],
        ],

        'slack' => [
            'webhook_url' => '',
            'channel' => null,
            'username' => null,
            'icon' => null,
        ],

        'discord' => [
            'webhook_url' => '',
            'username' => '',
            'avatar_url' => '',
        ],
    ],

    // backup:monitor warns when the newest backup is older than a day or they use too much space.
    'monitor_backups' => [
        [
            'name' => env('BACKUP_NAME', 'school-system'),
            'disks' => $disks,
            'health_checks' => [
                MaximumAgeInDays::class => 1,
                MaximumStorageInMegabytes::class => (int) env('BACKUP_MAX_MB', 20000),
            ],
        ],
    ],

    'cleanup' => [
        'strategy' => DefaultStrategy::class,

        'default_strategy' => [
            'keep_all_backups_for_days' => 7,
            'keep_daily_backups_for_days' => 16,
            'keep_weekly_backups_for_weeks' => 8,
            'keep_monthly_backups_for_months' => 4,
            'keep_yearly_backups_for_years' => 2,
            'delete_oldest_backups_when_using_more_megabytes_than' => (int) env('BACKUP_MAX_MB', 20000),
        ],

        'tries' => 1,
        'retry_delay' => 0,
    ],

];
