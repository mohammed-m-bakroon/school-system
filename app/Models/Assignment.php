<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * Homework for a course. Students upload their work before the due date and
 * the teacher grades each submission with a score and written feedback.
 */
class Assignment extends Model
{
    /** Private disk for worksheets and students' work. */
    public const DISK = 'local';

    /** Worksheet types a teacher can attach. */
    public const ATTACHMENT_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    protected $fillable = [
        'course_id',
        'lecture_id',
        'teacher_id',
        'title',
        'instructions',
        'attachment_path',
        'attachment_name',
        'due_at',
        'max_score',
        'allow_late',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'max_score' => 'integer',
            'allow_late' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Homework can only hang under a lecture of its own course.
        static::saving(function (Assignment $assignment): void {
            if ($assignment->lecture_id !== null
                && ! Lecture::query()->whereKey($assignment->lecture_id)->where('course_id', $assignment->course_id)->exists()) {
                $assignment->lecture_id = null;
            }
        });

        static::updated(function (Assignment $assignment): void {
            if ($assignment->wasChanged('attachment_path') && filled($assignment->getOriginal('attachment_path'))) {
                Storage::disk(self::DISK)->delete($assignment->getOriginal('attachment_path'));
            }
        });

        // The database removes the submissions by cascade, which fires no
        // submission events, so their files are removed here.
        static::deleting(function (Assignment $assignment): void {
            $files = $assignment->submissions()->pluck('file_path')->all();

            if (filled($assignment->attachment_path)) {
                $files[] = $assignment->attachment_path;
            }

            Storage::disk(self::DISK)->delete($files);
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

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('course_id', $teacher->courses()->select('courses.id'));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function isPastDue(): bool
    {
        return $this->due_at !== null && $this->due_at->isPast();
    }

    /** Students can still send (or replace) their work. */
    public function acceptsSubmissions(): bool
    {
        return $this->is_published && (! $this->isPastDue() || $this->allow_late);
    }
}
