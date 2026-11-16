<?php

namespace App\Filament\Forms;

use App\Enums\VideoUploadStatus;
use App\Models\VideoUpload;
use App\Services\VideoUploadService;
use Filament\Facades\Filament;
use Filament\Forms\Components\Field;

/**
 * The lecture form's "VdoCipher video ID" field, with an upload button.
 *
 * The file is sent to the school server in small pieces that survive a
 * dropped connection (see VideoUploadService), then the server forwards it
 * to VdoCipher in the background and the new video ID fills this field.
 */
class VdoCipherUpload extends Field
{
    protected string $view = 'filament.forms.vdocipher-upload';

    /** Largest file the upload button accepts, in megabytes. */
    public const MAX_MB = VideoUploadService::MAX_BYTES / 1024 / 1024;

    /** Base URL of the upload endpoints in the current panel. */
    public function uploadUrl(): string
    {
        return route('filament.'.Filament::getCurrentPanel()->getId().'.video-uploads.store');
    }

    /** An upload of the current video that is still being sent to VdoCipher (or failed). */
    public function pendingUpload(): ?array
    {
        $videoId = $this->getState();

        if (! is_string($videoId) || $videoId === '') {
            return null;
        }

        return VideoUpload::query()
            ->where('video_id', $videoId)
            ->whereIn('status', [VideoUploadStatus::Sending, VideoUploadStatus::Failed])
            ->latest()
            ->first()
            ?->toStatus();
    }
}
