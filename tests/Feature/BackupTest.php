<?php

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class BackupTest extends TestCase
{
    private string $source;

    protected function setUp(): void
    {
        parent::setUp();

        // Native separators, as in config/backup.php, so zip paths come out relative on Windows too.
        $this->source = storage_path('framework'.DIRECTORY_SEPARATOR.'testing'.DIRECTORY_SEPARATOR.'backup-source');
        $private = $this->source.DIRECTORY_SEPARATOR.'private';

        File::ensureDirectoryExists($private.DIRECTORY_SEPARATOR.'payments');
        File::ensureDirectoryExists($private.DIRECTORY_SEPARATOR.'livewire-tmp');
        File::put($private.DIRECTORY_SEPARATOR.'payments'.DIRECTORY_SEPARATOR.'receipt.jpg', 'receipt');
        File::put($private.DIRECTORY_SEPARATOR.'livewire-tmp'.DIRECTORY_SEPARATOR.'upload.tmp', 'temporary');

        config([
            'backup.backup.source.files.include' => [$private],
            'backup.backup.source.files.exclude' => [$private.DIRECTORY_SEPARATOR.'livewire-tmp'],
            'backup.backup.source.files.relative_path' => $this->source,
            'backup.backup.destination.disks' => ['backups'],
            'backup.backup.password' => null,
        ]);

        Storage::fake('backups');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->source);

        parent::tearDown();
    }

    public function test_the_backup_keeps_uploaded_files_and_skips_temporary_uploads(): void
    {
        $this->artisan('backup:run', ['--only-files' => true, '--disable-notifications' => true])
            ->assertSuccessful();

        $zips = Storage::disk('backups')->allFiles();
        $this->assertCount(1, $zips);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open(Storage::disk('backups')->path($zips[0])) === true);

        $names = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $names[] = str_replace('\\', '/', $zip->getNameIndex($i));
        }
        $zip->close();

        $this->assertContains('private/payments/receipt.jpg', $names);
        $this->assertEmpty(preg_grep('/livewire-tmp/', $names));
    }

    public function test_the_default_backup_covers_the_database_and_both_upload_folders(): void
    {
        $this->refreshApplication();

        $normalize = fn (array $paths): array => array_map(fn ($path) => str_replace('\\', '/', $path), $paths);
        $storage = str_replace('\\', '/', storage_path('app'));

        $this->assertSame([config('database.default')], config('backup.backup.source.databases'));
        $this->assertContains($storage.'/private', $normalize(config('backup.backup.source.files.include')));
        $this->assertContains($storage.'/public', $normalize(config('backup.backup.source.files.include')));
        $this->assertContains($storage.'/private/livewire-tmp', $normalize(config('backup.backup.source.files.exclude')));
        $this->assertContains('backups', config('backup.backup.destination.disks'));
        // Backups must never be stored inside a folder that is itself backed up.
        $this->assertStringNotContainsString('private', config('filesystems.disks.backups.root'));
        $this->assertStringNotContainsString('public', config('filesystems.disks.backups.root'));
    }

    public function test_backups_are_scheduled_every_night_and_checked_every_morning(): void
    {
        $commands = collect(app(Schedule::class)->events())
            ->map(fn ($event) => $event->command.' @ '.$event->expression)
            ->implode("\n");

        $this->assertMatchesRegularExpression('/backup:clean.* @ 30 1 \* \* \*/', $commands);
        $this->assertMatchesRegularExpression('/backup:run.* @ 0 2 \* \* \*/', $commands);
        $this->assertMatchesRegularExpression('/backup:monitor.* @ 0 9 \* \* \*/', $commands);
    }
}
