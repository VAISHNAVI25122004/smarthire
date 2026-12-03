<?php

namespace App\Services;

use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JobPostingStatusService
{
    // Allowed transitions. Anything not listed is rejected.
    private const TRANSITIONS = [
        'draft' => ['published'],
        'published' => ['closed'],
    ];

    public function transition(JobPosting $job, string $to, User $actor): void
    {
        $allowed = self::TRANSITIONS[$job->status] ?? [];

        if (! in_array($to, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => "A {$job->status} job cannot be changed to {$to}.",
            ]);
        }

        if ($to === 'published' && ! $job->company->isApproved()) {
            throw ValidationException::withMessages([
                'status' => 'Your company must be approved before you can publish jobs.',
            ]);
        }

        DB::transaction(function () use ($job, $to) {
            $job->status = $to;

            if ($to === 'published') {
                $job->published_at = now();
            }

            $job->save();
        });
    }
}
