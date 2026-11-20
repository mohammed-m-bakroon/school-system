<?php

namespace App\Models;

use App\Enums\CourseStatus;
use App\Jobs\DeleteVdoCipherVideo;
use App\Models\Concerns\HasPublicPhoto;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A course is also the "tenant" of the teacher panel: a teacher picks one of
 * their courses and every page shows that course.
 */
class Course extends Model implements HasName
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

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class)->withTimestamps();
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function courseMaterials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class);
    }

    /** Shown in the teacher panel's course switcher. */
    public function getFilamentName(): string
    {
        return (string) $this->title;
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

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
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
