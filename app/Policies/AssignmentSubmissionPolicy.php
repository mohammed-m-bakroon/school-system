<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\AssignmentSubmission;
use App\Models\Teacher;
use Illuminate\Contracts\Auth\Authenticatable;

/** Students' work is seen and graded by the teachers of that course only. */
class AssignmentSubmissionPolicy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user instanceof Admin || ($user instanceof Teacher && $user->is_active);
    }

    public function view(Authenticatable $user, AssignmentSubmission $submission): bool
    {
        return $user instanceof Admin
            || ($user instanceof Teacher && $user->is_active && $user->teaches($submission->assignment?->course_id));
    }

    /** Grading. */
    public function update(Authenticatable $user, AssignmentSubmission $submission): bool
    {
        return $this->view($user, $submission);
    }

    public function delete(Authenticatable $user, AssignmentSubmission $submission): bool
    {
        return $this->view($user, $submission);
    }

    /** Submissions come from students on the student site, never from the panel. */
    public function create(Authenticatable $user): bool
    {
        return false;
    }
}
