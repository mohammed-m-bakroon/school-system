<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Announcement extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'body',
        'author_type',
        'author_id',
        'author_name',
        'emailed_at',
    ];

    protected function casts(): array
    {
        return [
            'emailed_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function author(): MorphTo
    {
        return $this->morphTo();
    }

    /** School-wide news plus news of the courses the student is enrolled in. */
    public function scopeVisibleTo(Builder $query, Student $student): Builder
    {
        return $query->where(fn (Builder $query) => $query
            ->whereNull('course_id')
            ->orWhereIn('course_id', $student->enrollments()->select('course_id')));
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('course_id', $teacher->courses()->select('courses.id'));
    }
}
