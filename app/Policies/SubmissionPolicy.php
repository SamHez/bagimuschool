<?php

namespace App\Policies;

use App\Enums\StaffRole;
use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        return $user->hasStaffAccess($submission->kind->role());
    }

    public function update(User $user, Submission $submission): bool
    {
        return $this->view($user, $submission);
    }

    public function downloadCv(User $user): bool
    {
        return $user->hasStaffAccess(StaffRole::Recruiter);
    }
}
