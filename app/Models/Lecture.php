<?php

namespace App\Models;

use App\Models\Concerns\HasPublicPhoto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lecture extends Model
{
    use HasFactory, HasPublicPhoto;

    protected $fillable = [
        'course_id',
        'title',
        'summary',
        'photo',
        'starts_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->where('course_id', $teacher->course_id ?? 0);
    }
}
