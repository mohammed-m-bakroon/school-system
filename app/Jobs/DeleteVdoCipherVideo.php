<?php

namespace App\Jobs;

use App\Models\Lecture;
use App\Models\VideoUpload;
use App\Services\VdoCipher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;

/**
 * Deletes a video from VdoCipher once no lecture uses it any more (after a
 * lecture is deleted, or its video is replaced or removed).
 */
class DeleteVdoCipherVideo implements ShouldQueue
{
    use Queueable;

    /** VdoCipher can be briefly unavailable (or paused until a plan is renewed). */
    public int $tries = 5;

    /** @var list<int> seconds */
    public array $backoff = [60, 300, 1800, 7200];

    public function __construct(public string $videoId)
    {
        $this->afterCommit();
    }

    public function handle(VdoCipher $vdo): void
    {
        // Checked when the job runs, not when it was queued: another lecture
        // may have started using this video in the meantime.
        if (Lecture::query()->where('video_id', $this->videoId)->exists() || ! $vdo->isConfigured()) {
            return;
        }

        if ($vdo->deleteVideo($this->videoId)) {
            // Picking the same file again must not reuse a deleted video.
            VideoUpload::query()->where('video_id', $this->videoId)->get()->each(function (VideoUpload $upload): void {
                $upload->deleteFile();
                $upload->delete();
            });

            return;
        }

        $error = new RuntimeException("Could not delete VdoCipher video {$this->videoId}.");

        // On a real queue, fail so the job is retried later. With the `sync`
        // queue (local development) a failure must not break the admin's save.
        if ($this->job && $this->job->getConnectionName() !== 'sync') {
            throw $error;
        }

        report($error);
    }

    /** Called by any lecture change that stops using a video. */
    public static function forUnused(?string $videoId): void
    {
        if (filled($videoId)) {
            dispatch(new self($videoId));
        }
    }
}
