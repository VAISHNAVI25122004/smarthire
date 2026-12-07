<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /** A recruiter can act on an application only if it is for a drive their company posted. */
    public function manage(User $user, Application $application): bool
    {
        return $user->isRecruiter()
            && $user->company_id !== null
            && $application->jobPosting?->company_id === $user->company_id;
    }
}
