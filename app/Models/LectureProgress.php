<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\UniqueConstraintViolationException;

class LectureProgress extends Model
{
    protected $table = 'lecture_progress';

    protected $fillable = [
        'student_id',
        'lecture_id',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function lecture(): BelongsTo
    {
        return $this->belongsTo(Lecture::class);
    }

    /** The row for this student and lecture, created on first use (race-safe). */
    public static function for(Student $student, Lecture $lecture): self
    {
        $attributes = ['student_id' => $student->id, 'lecture_id' => $lecture->id];

        try {
            return self::query()->firstOrCreate($attributes);
        } catch (UniqueConstraintViolationException) {
            return self::query()->where($attributes)->firstOrFail();
        }
    }
}
