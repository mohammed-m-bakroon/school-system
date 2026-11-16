<?php

namespace Tests;

use App\Models\Course;
use App\Models\Teacher;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Opens the teacher panel on one of the signed-in teacher's courses (the
     * panel always works inside a course chosen in its course switcher).
     */
    protected function useTeacherPanel(?Course $course = null): void
    {
        Filament::setCurrentPanel('teacher');

        /** @var Teacher|null $teacher */
        $teacher = auth('teacher')->user();

        Filament::setTenant($course ?? $teacher?->courses()->orderBy('courses.id')->first());

        // Booting registers the "selected course only" query scopes, as a real
        // panel request does.
        Filament::bootCurrentPanel();
    }
}
