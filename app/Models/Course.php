<?php

namespace App\Models;

use App\Enums\CourseStatus;
use App\Jobs\DeleteVdoCipherVideo;
use App\Models\Concerns\HasPublicPhoto;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory, HasPublicPhoto;

    protected $fillable = [
        'title',
        'summary',
        'photo',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'status' => CourseStatus::class,
        ];
    }

    /** @var list<string> VdoCipher videos of this course's lectures, captured before delete. */
    private array $videoIdsToDelete = [];

    protected static function booted(): void
    {
        // The database deletes a course's lectures by cascade, which fires no
        // lecture events, so the course collects their videos itself.
        static::deleting(function (Course $course): void {
            $course->videoIdsToDelete = $course->lectures()->whereNotNull('video_id')->pluck('video_id')->unique()->values()->all();
        });

        static::deleted(function (Course $course): void {
            foreach ($course->videoIdsToDelete as $videoId) {
                DeleteVdoCipherVideo::forUnused($videoId);
            }
        });
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function lectures(): HasMany
    {
        return $this->hasMany(Lecture::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments')->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Paid courses are joined through an approved payment, not the Enroll button. */
    public function requiresPayment(): bool
    {
        return $this->price > 0;
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
