<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\QuizAttempt;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Attempts are results: nobody edits them. Deleting one gives the student
 * that attempt back (e.g. their connection dropped mid-quiz).
 */
class QuizAttemptPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin || ($user instanceof Teacher && $user->is_active && $user->course_id !== null);
    }

    public function view(Authenticatable $user, QuizAttempt $attempt): bool
    {
        return $this->ownsCourse($user, $attempt);
    }

    public function create(Authenticatable $user): bool
    {
        return false;
    }

    public function update(Authenticatable $user, QuizAttempt $attempt): bool
    {
        return false;
    }

    public function delete(Authenticatable $user, QuizAttempt $attempt): bool
    {
        return $this->ownsCourse($user, $attempt);
    }

    private function ownsCourse(Authenticatable $user, QuizAttempt $attempt): bool
    {
        return $user instanceof Admin
            || ($user instanceof Teacher && $user->is_active && $attempt->quiz->course_id === $user->course_id);
    }
}
