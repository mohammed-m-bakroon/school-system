<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = [
        'course_id',
        'lecture_id',
        'title',
        'description',
        'pass_mark',
        'time_limit_minutes',
        'max_attempts',
        'is_published',
        'available_until',
    ];

    protected function casts(): array
    {
        return [
            'pass_mark' => 'integer',
            'time_limit_minutes' => 'integer',
            'max_attempts' => 'integer',
            'is_published' => 'boolean',
            'available_until' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // A quiz can only hang under a lecture of its own course.
        static::saving(function (Quiz $quiz): void {
            if ($quiz->lecture_id !== null
                && ! Lecture::query()->whereKey($quiz->lecture_id)->where('course_id', $quiz->course_id)->exists()) {
                $quiz->lecture_id = null;
            }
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

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('position')->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('course_id', $teacher->courses()->select('courses.id'));
    }

    /** Published and not past its closing date. */
    public function isOpen(): bool
    {
        return $this->is_published && ($this->available_until === null || $this->available_until->isFuture());
    }
}
