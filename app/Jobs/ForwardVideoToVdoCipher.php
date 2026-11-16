<?php

namespace App\Jobs;

use App\Enums\VideoUploadStatus;
use App\Models\VideoUpload;
use App\Services\VideoUploadService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Sends an uploaded lecture video from the school server to VdoCipher.
 * Runs on its own long-running queue (see config/queue.php, `video-uploads`).
 */
class ForwardVideoToVdoCipher implements ShouldQueue
{
    use Queueable;

    /** A big file on a slow connection: keep trying for about 3 hours. */
    public int $tries = 6;

    /** @var list<int> seconds */
    public array $backoff = [60, 300, 900, 1800, 3600];

    /** Seconds one attempt may run (a 4 GB file on a slow link). */
    public int $timeout = 21000;

    public function __construct(public VideoUpload $upload)
    {
        $this->onConnection('video-uploads');
        $this->onQueue('video-uploads');
    }

    public function handle(VideoUploadService $uploads): void
    {
        $uploads->forward($this->upload->fresh() ?? $this->upload);
    }

    public function failed(?Throwable $exception): void
    {
        $this->upload->fresh()?->update([
            'status' => VideoUploadStatus::Failed,
            'error' => $exception?->getMessage() ?: 'Sending the video to VdoCipher failed.',
        ]);
    }
}
