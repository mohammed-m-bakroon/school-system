<?php

namespace App\Console\Commands;

use App\Enums\VideoUploadStatus;
use App\Jobs\DeleteVdoCipherVideo;
use App\Models\VideoUpload;
use Illuminate\Console\Command;

/**
 * Daily tidy-up of video uploads:
 * - unfinished uploads not touched for 2 days: the pieces are deleted;
 * - finished uploads older than a day: the record goes, and the VdoCipher
 *   video too if no lecture was saved with it;
 * - failed sends older than 7 days: the file and the empty VdoCipher video go.
 */
class CleanVideoUploads extends Command
{
    protected $signature = 'videos:clean-uploads';

    protected $description = 'Delete abandoned video uploads and unused VdoCipher videos';

    public function handle(): int
    {
        $removed = 0;

        $rules = [
            [[VideoUploadStatus::Receiving, VideoUploadStatus::Received], now()->subDays(2)],
            [[VideoUploadStatus::Done], now()->subDay()],
            [[VideoUploadStatus::Failed], now()->subDays(7)],
        ];

        foreach ($rules as [$statuses, $before]) {
            VideoUpload::query()
                ->whereIn('status', $statuses)
                ->where('updated_at', '<', $before)
                ->each(function (VideoUpload $upload) use (&$removed): void {
                    $upload->deleteFile();
                    // Skipped by the job when a lecture uses the video.
                    DeleteVdoCipherVideo::forUnused($upload->video_id);
                    $upload->delete();
                    $removed++;
                });
        }

        $this->info("Removed {$removed} old video uploads.");

        return self::SUCCESS;
    }
}
