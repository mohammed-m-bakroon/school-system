<?php

namespace App\Services;

use App\Enums\VideoUploadStatus;
use App\Exceptions\SchoolException;
use App\Jobs\DeleteVdoCipherVideo;
use App\Jobs\ForwardVideoToVdoCipher;
use App\Models\Lecture;
use App\Models\VideoUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Resumable lecture video uploads.
 *
 * The browser sends the file to the school server in small pieces, one at a
 * time, each confirmed before the next. A dropped connection costs one
 * piece, and picking the same file again later continues where it stopped.
 * Once every piece is here, a background job sends the file to VdoCipher
 * and retries on its own, so the teacher does not have to wait for it.
 */
class VideoUploadService
{
    /** Largest video accepted, in bytes (4 GB). */
    public const MAX_BYTES = 4096 * 1024 * 1024;

    /** Preferred piece size. Smaller pieces lose less on a dropped connection. */
    private const PREFERRED_CHUNK = 5 * 1024 * 1024;

    /** Unfinished uploads one person can have at once. */
    private const MAX_ACTIVE = 5;

    public function __construct(private VdoCipher $vdo) {}

    /** Starts an upload, or finds the one already started for the same file. */
    public function start(Model $uploader, string $fileName, int $fileSize, int $lastModified, string $title): VideoUpload
    {
        if ($fileSize <= 0 || $fileSize > self::MAX_BYTES) {
            throw new SchoolException('This file is larger than 4 GB.');
        }

        $fileName = Str::limit(basename(trim($fileName)), 200, '') ?: 'video';
        $fingerprint = hash('sha256', implode('|', [$fileName, $fileSize, $lastModified]));

        $existing = VideoUpload::query()
            ->whereMorphedTo('uploader', $uploader)
            ->where('fingerprint', $fingerprint)
            ->latest()
            ->first();

        if ($existing) {
            // The pieces were deleted (cleanup, or a new server): start over.
            if ($existing->status === VideoUploadStatus::Receiving && $existing->received_bytes > 0 && ! is_file($existing->path())) {
                $existing->update(['received_bytes' => 0]);
            }

            return $existing;
        }

        $active = VideoUpload::query()
            ->whereMorphedTo('uploader', $uploader)
            ->where('status', VideoUploadStatus::Receiving)
            ->count();

        if ($active >= self::MAX_ACTIVE) {
            throw new SchoolException('You have too many unfinished uploads. Finish one of them first, or wait for old ones to be cleared.');
        }

        $title = Str::limit(trim(strip_tags($title)), 150, '') ?: 'Lecture video '.now()->format('Y-m-d H:i');

        return VideoUpload::query()->create([
            'uploader_type' => $uploader->getMorphClass(),
            'uploader_id' => $uploader->getKey(),
            'fingerprint' => $fingerprint,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'chunk_size' => self::chunkSize(),
            'title' => $title,
            'status' => VideoUploadStatus::Receiving,
        ]);
    }

    /**
     * Adds one piece. $offset is where the browser thinks the piece starts;
     * if it does not match what the server has, nothing is written and the
     * caller is told where to continue from.
     *
     * @throws OffsetMismatch
     */
    public function append(VideoUpload $upload, int $offset, UploadedFile $chunk): VideoUpload
    {
        $path = $upload->path();

        if (! is_dir(dirname($path))) {
            @mkdir(dirname($path), 0775, true);
        }

        $handle = fopen($path, 'c+');

        if ($handle === false) {
            throw new RuntimeException('Cannot open the upload file.');
        }

        try {
            // One piece at a time per upload, even if the browser retries
            // while an earlier request is still being written.
            flock($handle, LOCK_EX);
            $upload->refresh();

            if ($upload->status !== VideoUploadStatus::Receiving) {
                throw new SchoolException('This upload is already complete.', 409);
            }

            if ($offset !== $upload->received_bytes) {
                throw new OffsetMismatch($upload);
            }

            $expected = min($upload->chunk_size, $upload->file_size - $offset);

            if ($chunk->getSize() !== $expected) {
                throw new SchoolException('This piece of the file arrived incomplete. It will be sent again.');
            }

            // Drop anything a broken earlier request wrote past the last
            // confirmed byte, then add this piece.
            ftruncate($handle, $upload->received_bytes);
            fseek($handle, $upload->received_bytes);

            $source = fopen($chunk->getRealPath(), 'rb');
            $written = stream_copy_to_stream($source, $handle);
            fclose($source);
            fflush($handle);

            if ($written !== $expected) {
                throw new RuntimeException('Could not save the piece to disk.');
            }

            $received = $upload->received_bytes + $written;

            $upload->update([
                'received_bytes' => $received,
                'status' => $received >= $upload->file_size ? VideoUploadStatus::Received : VideoUploadStatus::Receiving,
            ]);

            return $upload;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * Called when every piece has arrived (or to retry a failed send).
     * Creates the video on VdoCipher, so the lecture can be saved with its
     * ID right away, and queues sending the file.
     */
    public function complete(VideoUpload $upload): VideoUpload
    {
        return match ($upload->status) {
            VideoUploadStatus::Receiving => throw new SchoolException('The upload is not finished yet.'),
            VideoUploadStatus::Sending, VideoUploadStatus::Done => $upload,
            VideoUploadStatus::Received => $this->createVideoAndQueue($upload),
            VideoUploadStatus::Failed => $this->retry($upload),
        };
    }

    private function createVideoAndQueue(VideoUpload $upload): VideoUpload
    {
        $credentials = $this->vdo->createUpload($upload->title);

        $upload->update([
            'video_id' => $credentials['video_id'],
            'upload_credentials' => $credentials,
            'status' => VideoUploadStatus::Sending,
            'error' => null,
        ]);

        ForwardVideoToVdoCipher::dispatch($upload);

        return $upload;
    }

    private function retry(VideoUpload $upload): VideoUpload
    {
        if (! is_file($upload->path())) {
            throw new SchoolException('The file is no longer on the school server. Please upload it again.');
        }

        $upload->update(['status' => VideoUploadStatus::Sending, 'error' => null]);
        ForwardVideoToVdoCipher::dispatch($upload);

        return $upload;
    }

    /**
     * Sends the joined file to VdoCipher (run by the queued job).
     *
     * VdoCipher's signed upload form expires. If it was refused, a new video
     * is created and any lecture already saved with the old ID is moved to
     * the new one.
     */
    public function forward(VideoUpload $upload): void
    {
        if ($upload->status !== VideoUploadStatus::Sending) {
            return;
        }

        if (! is_file($upload->path())) {
            throw new SchoolException('The file is no longer on the school server. Please upload it again.');
        }

        $response = $this->send($upload);

        // 403 = the signed form expired. Other refusals are not fixed by a new video.
        if ($response->status() === 403) {
            $this->replaceVideo($upload);
            $response = $this->send($upload);
        }

        if (! $response->successful()) {
            throw new RuntimeException('VdoCipher storage refused the file: HTTP '.$response->status());
        }

        $upload->update([
            'status' => VideoUploadStatus::Done,
            'upload_credentials' => null,
            'error' => null,
        ]);
        $upload->deleteFile();
    }

    private function send(VideoUpload $upload)
    {
        $credentials = $upload->upload_credentials;
        $file = fopen($upload->path(), 'rb');

        try {
            return Http::timeout(6 * 3600)
                ->connectTimeout(30)
                // Order matters for S3: the signed fields first, the file last.
                ->attach('file', $file, $upload->file_name)
                ->post($credentials['upload_url'], $credentials['fields']);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Could not reach VdoCipher storage: '.$exception->getMessage(), 0, $exception);
        } finally {
            if (is_resource($file)) {
                fclose($file);
            }
        }
    }

    private function replaceVideo(VideoUpload $upload): void
    {
        $old = $upload->video_id;
        $credentials = $this->vdo->createUpload($upload->title);

        $upload->update(['video_id' => $credentials['video_id'], 'upload_credentials' => $credentials]);

        Lecture::query()->where('video_id', $old)->each(
            fn (Lecture $lecture) => $lecture->update(['video_id' => $credentials['video_id']]),
        );

        // The old video is empty; delete it once nothing uses it.
        DeleteVdoCipherVideo::forUnused($old);
    }

    /** The piece size, kept under this server's PHP upload limits. */
    public static function chunkSize(): int
    {
        $limit = min(
            self::iniBytes((string) ini_get('upload_max_filesize')),
            self::iniBytes((string) ini_get('post_max_size')),
        );

        // Leave room for the rest of the request.
        return max(256 * 1024, min(self::PREFERRED_CHUNK, $limit - 64 * 1024));
    }

    private static function iniBytes(string $value): int
    {
        $value = trim($value);

        if ($value === '' || $value === '0') {
            return PHP_INT_MAX;
        }

        $number = (int) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
