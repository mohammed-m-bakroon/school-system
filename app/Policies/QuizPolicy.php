<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Quiz;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

/** Admins manage every quiz; a teacher only the quizzes of their own course. */
class QuizPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin || $this->isAssignedTeacher($user);
    }

    public function view(Authenticatable $user, Quiz $quiz): bool
    {
        return $user instanceof Admin || ($this->isAssignedTeacher($user) && $quiz->course_id === $user->course_id);
    }

    public function create(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(Authenticatable $user, Quiz $quiz): bool
    {
        return $this->view($user, $quiz);
    }

    public function delete(Authenticatable $user, Quiz $quiz): bool
    {
        return $this->view($user, $quiz);
    }

    public function deleteAny(Authenticatable $user): bool
    {
        return $this->viewAny($user);
    }

    private function isAssignedTeacher(Authenticatable $user): bool
    {
        return $user instanceof Teacher && $user->is_active && $user->course_id !== null;
    }
}
