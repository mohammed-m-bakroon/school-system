<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\UniqueConstraintViolationException;

class LectureProgress extends Model
{
    /** Length of one tracked part of a video, in seconds. */
    public const SEGMENT_SECONDS = 10;

    /** Watching this share of a video marks the lecture completed. */
    public const COMPLETE_AT_PERCENT = 90;

    /** Longest video we track (6 hours); anything longer is capped. */
    public const MAX_DURATION_SECONDS = 21600;

    protected $table = 'lecture_progress';

    protected $fillable = [
        'student_id',
        'lecture_id',
        'started_at',
        'completed_at',
        'position_seconds',
        'duration_seconds',
        'watched_segments',
        'watched_percent',
        'last_watched_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'last_watched_at' => 'datetime',
            'position_seconds' => 'integer',
            'duration_seconds' => 'integer',
            'watched_percent' => 'integer',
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

    /**
     * Saves a report from the player: where the student is now, and the
     * segments they watched since the last report.
     *
     * A report can only add as many new segments as could really have been
     * played since the last one (allowing 2x speed), so a hand-made request
     * cannot mark a whole video as watched at once.
     *
     * @param  list<int>  $segments
     */
    public function recordWatch(int $position, int $duration, array $segments): void
    {
        $duration = min(max($duration, 1), self::MAX_DURATION_SECONDS);
        // A video's length does not change; keep the longest reported so a
        // short value cannot make a few seconds count as the whole video.
        $duration = max($duration, (int) $this->duration_seconds);
        $count = (int) ceil($duration / self::SEGMENT_SECONDS);

        $watched = str_pad(substr((string) $this->watched_segments, 0, $count), $count, '0');

        $since = $this->last_watched_at ?? $this->started_at ?? now();
        $elapsed = max(0, (int) $since->diffInSeconds(now(), true));
        $allowed = (int) ceil($elapsed * 2 / self::SEGMENT_SECONDS) + 2;

        $new = collect($segments)
            ->map(fn ($segment) => (int) $segment)
            ->filter(fn (int $segment) => $segment >= 0 && $segment < $count && $watched[$segment] === '0')
            ->unique()
            ->sort()
            ->take($allowed);

        foreach ($new as $segment) {
            $watched[$segment] = '1';
        }

        $percent = (int) floor(substr_count($watched, '1') / $count * 100);

        $this->fill([
            'started_at' => $this->started_at ?? now(),
            'position_seconds' => min(max($position, 0), $duration),
            'duration_seconds' => $duration,
            'watched_segments' => $watched,
            'watched_percent' => $percent,
            'last_watched_at' => now(),
        ]);

        // Watching completes a lecture; it never un-completes one.
        if ($percent >= self::COMPLETE_AT_PERCENT && $this->completed_at === null) {
            $this->completed_at = now();
        }

        $this->save();
    }

    /** Where the player should start: the saved spot, unless the video was nearly over. */
    public function resumeAt(): int
    {
        $position = (int) $this->position_seconds;
        $duration = (int) $this->duration_seconds;

        return $duration > 0 && $position >= $duration - 15 ? 0 : $position;
    }
}
