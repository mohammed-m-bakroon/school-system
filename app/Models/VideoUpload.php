<?php

namespace App\Models;

use App\Enums\VideoUploadStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class VideoUpload extends Model
{
    use HasUlids;

    protected $fillable = [
        'uploader_type',
        'uploader_id',
        'fingerprint',
        'file_name',
        'file_size',
        'received_bytes',
        'chunk_size',
        'title',
        'status',
        'video_id',
        'upload_credentials',
        'error',
    ];

    protected $hidden = ['upload_credentials'];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'received_bytes' => 'integer',
            'chunk_size' => 'integer',
            'status' => VideoUploadStatus::class,
            'upload_credentials' => 'encrypted:array',
        ];
    }

    public function uploader(): MorphTo
    {
        return $this->morphTo();
    }

    /** Where the pieces are joined on the school server while uploading. */
    public function path(): string
    {
        return Storage::disk('local')->path('video-uploads/'.$this->id.'.part');
    }

    public function deleteFile(): void
    {
        Storage::disk('local')->delete('video-uploads/'.$this->id.'.part');
    }

    /** What the upload field shows. */
    public function toStatus(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'received_bytes' => $this->received_bytes,
            'file_size' => $this->file_size,
            'chunk_size' => $this->chunk_size,
            'video_id' => $this->video_id,
            'error' => $this->error,
        ];
    }
}
