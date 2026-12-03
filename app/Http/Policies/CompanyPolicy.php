<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    /** Admins manage any company. A recruiter can update only their own company. */
    public function update(User $user, Company $company): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isRecruiter() && $user->company_id === $company->id;
    }

    /** Only admins approve or reject companies. */
    public function review(User $user): bool
    {
        return $user->isAdmin();
    }
}
