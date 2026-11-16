<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

/**
 * A file a teacher shares with the students of a course: the course book,
 * or slides and worksheets for one lecture. Files are kept on the private
 * disk and only reach students through an enrollment-checked download.
 */
class CourseMaterial extends Model
{
    /** Private disk the files are stored on. */
    public const DISK = 'local';

    /** File types teachers can upload, by MIME type. */
    public const ACCEPTED_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/plain',
        'image/jpeg',
        'image/png',
        'image/webp',
        'audio/mpeg',
        'audio/mp4',
        'application/zip',
        'application/x-zip-compressed',
    ];

    /** Shown in the browser instead of downloaded. */
    private const INLINE_TYPES = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp', 'audio/mpeg', 'audio/mp4'];

    /** Upper limit for one file; the server's PHP upload limit may be lower. */
    private const MAX_MB = 100;

    protected $fillable = [
        'course_id',
        'lecture_id',
        'title',
        'description',
        'file_path',
        'file_name',
        'mime_type',
        'size',
        'author_type',
        'author_id',
        'author_name',
        'sort',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'sort' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Keep the type and size in step with the stored file.
        static::saving(function (CourseMaterial $material): void {
            if ($material->isDirty('file_path') && filled($material->file_path)) {
                $disk = Storage::disk(self::DISK);
                $material->size = (int) $disk->size($material->file_path);
                $material->mime_type = $disk->mimeType($material->file_path) ?: null;
            }
        });

        // A replaced or deleted file is removed from the disk.
        static::updated(function (CourseMaterial $material): void {
            if ($material->wasChanged('file_path') && filled($material->getOriginal('file_path'))) {
                Storage::disk(self::DISK)->delete($material->getOriginal('file_path'));
            }
        });

        static::deleted(function (CourseMaterial $material): void {
            Storage::disk(self::DISK)->delete($material->file_path);
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lecture(): BelongsTo
    {
        return $this->belongsTo(Lecture::class);
    }

    public function author(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('course_id', $teacher->courses()->select('courses.id'));
    }

    public function opensInBrowser(): bool
    {
        return in_array($this->mime_type, self::INLINE_TYPES, true);
    }

    /** Largest upload this server accepts, in kilobytes (for form validation). */
    public static function maxKilobytes(): int
    {
        $phpLimit = min(self::iniBytes((string) ini_get('upload_max_filesize')), self::iniBytes((string) ini_get('post_max_size')));

        return (int) floor(min(self::MAX_MB * 1024 * 1024, $phpLimit) / 1024);
    }

    private static function iniBytes(string $value): int
    {
        $value = trim($value);

        if ($value === '' || $value === '0' || $value === '-1') {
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
