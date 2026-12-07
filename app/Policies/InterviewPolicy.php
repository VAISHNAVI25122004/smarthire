<?php

namespace App\Policies;

use App\Models\Interview;
use App\Models\User;

class InterviewPolicy
{
    /** A recruiter can manage an interview only if it belongs to a drive their company posted. */
    public function manage(User $user, Interview $interview): bool
    {
        return $user->isRecruiter()
            && $user->company_id !== null
            && $interview->application?->jobPosting?->company_id === $user->company_id;
    }
}
