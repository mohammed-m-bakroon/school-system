<?php

namespace App\Models;

use App\Enums\LectureVideoType;
use App\Jobs\DeleteVdoCipherVideo;
use App\Models\Concerns\HasPublicPhoto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecture extends Model
{
    use HasFactory, HasPublicPhoto;

    protected $fillable = [
        'course_id',
        'title',
        'summary',
        'photo',
        'video_type',
        'video_id',
        'video_url',
        'starts_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'video_type' => LectureVideoType::class,
        ];
    }

    protected static function booted(): void
    {
        // Keep only the field that matches the chosen source, so switching from
        // a protected video to a link (or to none) leaves nothing stale behind.
        static::saving(function (Lecture $lecture): void {
            if ($lecture->video_type !== LectureVideoType::VdoCipher) {
                $lecture->video_id = null;
            }

            if ($lecture->video_type !== LectureVideoType::Url) {
                $lecture->video_url = null;
            }
        });

        // Remove the old video from VdoCipher when it is replaced or removed,
        // or when the lecture is deleted. The job skips videos still in use.
        static::updated(function (Lecture $lecture): void {
            if ($lecture->wasChanged('video_id')) {
                DeleteVdoCipherVideo::forUnused($lecture->getOriginal('video_id'));
            }
        });

        static::deleted(function (Lecture $lecture): void {
            DeleteVdoCipherVideo::forUnused($lecture->video_id);
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LectureProgress::class);
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('course_id', $teacher->courses()->select('courses.id'));
    }

    public function hasVideo(): bool
    {
        return match ($this->video_type) {
            LectureVideoType::VdoCipher => filled($this->video_id),
            LectureVideoType::Url => self::embedUrlFor($this->video_url) !== null,
            default => false,
        };
    }

    /**
     * Turns a YouTube or Vimeo page link into its embed URL. Any other host
     * returns null, so a lecture can never embed an arbitrary site.
     */
    public static function embedUrlFor(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $parts = parse_url(trim($url));

        if ($parts === false || ! in_array($parts['scheme'] ?? '', ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower(preg_replace('/^(www\.|m\.)/', '', $parts['host'] ?? ''));
        $path = $parts['path'] ?? '';
        parse_str($parts['query'] ?? '', $query);
        $isYoutube = in_array($host, ['youtube.com', 'youtube-nocookie.com'], true);

        $youtubeId = match (true) {
            $host === 'youtu.be' => ltrim($path, '/'),
            $isYoutube && $path === '/watch' => (string) ($query['v'] ?? ''),
            $isYoutube && preg_match('#^/(embed|shorts|live)/([^/]+)#', $path, $m) === 1 => $m[2],
            default => null,
        };

        if ($youtubeId !== null) {
            return preg_match('/^[A-Za-z0-9_-]{6,20}$/', $youtubeId) === 1
                ? 'https://www.youtube-nocookie.com/embed/'.$youtubeId
                : null;
        }

        if (in_array($host, ['vimeo.com', 'player.vimeo.com'], true)
            && preg_match('#^/(?:video/)?(\d+)(?:/([0-9a-f]+))?#', $path, $m) === 1) {
            $hash = $m[2] ?? ($query['h'] ?? null);

            return 'https://player.vimeo.com/video/'.$m[1]
                .(is_string($hash) && preg_match('/^[0-9a-f]+$/', $hash) === 1 ? '?h='.$hash : '');
        }

        return null;
    }
}
