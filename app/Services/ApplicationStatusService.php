<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\ApplicationStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicationStatusService
{
    // Allowed moves. Anything not listed is rejected. Withdrawn and selected/rejected have no moves.
    private const TRANSITIONS = [
        'applied' => ['shortlisted', 'rejected', 'withdrawn'],
        'shortlisted' => ['interview', 'rejected'],
        'interview' => ['selected', 'rejected'],
    ];

    public static function nextStatuses(string $from): array
    {
        return self::TRANSITIONS[$from] ?? [];
    }

    public function transition(Application $application, string $to, User $actor): void
    {
        // Only the candidate can withdraw. Only a recruiter can make any other move.
        if ($to === 'withdrawn' && ! $actor->isCandidate()) {
            throw ValidationException::withMessages(['status' => 'Only the candidate can withdraw an application.']);
        }

        if ($to !== 'withdrawn' && ! $actor->isRecruiter()) {
            throw ValidationException::withMessages(['status' => 'Only a recruiter can change this status.']);
        }

        DB::transaction(function () use ($application, $to, $actor) {
            // Lock the row, then check against the current status, not a possibly stale copy.
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            $from = $locked->status;

            if (! in_array($to, self::nextStatuses($from), true)) {
                throw ValidationException::withMessages([
                    'status' => "This application cannot move from {$from} to {$to}.",
                ]);
            }

            $locked->update(['status' => $to]);

            ApplicationStatusHistory::create([
                'application_id' => $locked->id,
                'from_status' => $from,
                'to_status' => $to,
                'changed_by' => $actor->id,
            ]);

            AuditLog::record('application.status_changed', $locked, [
                'from' => $from,
                'to' => $to,
            ]);
        });

        $application->refresh();

        // Tell the candidate only when a recruiter moves the application forward.
        if ($actor->isRecruiter()) {
            $application->candidateProfile->user->notify(new ApplicationStatusChanged($application, $to));
        }
    }
}