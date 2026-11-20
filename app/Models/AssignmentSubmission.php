<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/** A student's work for one assignment, and the teacher's grade for it. */
class AssignmentSubmission extends Model
{
    /** What students can upload: photos of written work, PDFs, Word files. */
    public const ACCEPTED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];

    public const MAX_KB = 10 * 1024;

    /** Shown in the browser instead of downloaded. */
    private const INLINE_TYPES = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];

    protected $fillable = [
        'assignment_id',
        'student_id',
        'file_path',
        'file_name',
        'mime_type',
        'size',
        'note',
        'submitted_at',
        'is_late',
        'score',
        'feedback',
        'graded_by',
        'graded_at',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'submitted_at' => 'datetime',
            'is_late' => 'boolean',
            'score' => 'integer',
            'graded_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // A replaced or deleted file is removed from the disk.
        static::updated(function (AssignmentSubmission $submission): void {
            if ($submission->wasChanged('file_path') && filled($submission->getOriginal('file_path'))) {
                Storage::disk(Assignment::DISK)->delete($submission->getOriginal('file_path'));
            }
        });

        static::deleted(function (AssignmentSubmission $submission): void {
            Storage::disk(Assignment::DISK)->delete($submission->file_path);
        });
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'graded_by');
    }

    public function isGraded(): bool
    {
        return $this->graded_at !== null;
    }

    public function opensInBrowser(): bool
    {
        return in_array($this->mime_type, self::INLINE_TYPES, true);
    }
}
