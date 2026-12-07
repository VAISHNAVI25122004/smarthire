<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\Resume;
use App\Models\User;

class ResumePolicy
{
    /**
     * Admin: always. Candidate: only their own resume.
     * Recruiter: only if the candidate applied to one of their company's jobs.
     */
    public function view(User $user, Resume $resume): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCandidate()) {
            return $user->candidateProfile?->id === $resume->candidate_profile_id;
        }

        if ($user->isRecruiter() && $user->company_id !== null) {
            return Application::where('candidate_profile_id', $resume->candidate_profile_id)
                ->whereHas('jobPosting', fn ($q) => $q->where('company_id', $user->company_id))
                ->exists();
        }

        return false;
    }
}
