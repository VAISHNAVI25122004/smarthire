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
    // Allowed moves. Anything not listed is rejected.
    private const TRANSITIONS = [
        'applied' => ['shortlisted', 'rejected', 'withdrawn'],
        'shortlisted' => ['interview', 'rejected'],
        'interview' => ['selected', 'rejected'],
        'selected' => ['offered'],
        'offered' => ['accepted', 'declined', 'expired'],
    ];

    // Moves only the candidate can make.
    private const CANDIDATE_MOVES = ['withdrawn', 'accepted', 'declined'];

    // Offer moves can only come from the offer flow, never from the recruiter's status dropdown.
    private const OFFER_MOVES = ['offered', 'accepted', 'declined', 'expired'];

    public static function nextStatuses(string $from): array
    {
        return self::TRANSITIONS[$from] ?? [];
    }

    /** $actor is null only for the system (automatic offer expiry). */
    public function transition(Application $application, string $to, ?User $actor = null, bool $viaOffer = false): void
    {
        if (in_array($to, self::OFFER_MOVES, true) && ! $viaOffer) {
            throw ValidationException::withMessages(['status' => 'Offer statuses are set through the offer flow.']);
        }

        if ($to === 'expired') {
            if ($actor !== null) {
                throw ValidationException::withMessages(['status' => 'Offers expire automatically.']);
            }
        } elseif (in_array($to, self::CANDIDATE_MOVES, true)) {
            if ($actor === null || ! $actor->isCandidate()) {
                throw ValidationException::withMessages(['status' => 'Only the candidate can make this change.']);
            }
        } elseif ($actor === null || ! $actor->isRecruiter()) {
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
                'changed_by' => $actor?->id,
            ]);

            AuditLog::record('application.status_changed', $locked, [
                'from' => $from,
                'to' => $to,
            ]);
        });

        $application->refresh();

        // Tell the candidate when a recruiter moves the application. Offer emails are sent by OfferService.
        if ($actor?->isRecruiter() && ! $viaOffer) {
            $application->candidateProfile->user->notify(new ApplicationStatusChanged($application, $to));
        }
    }
}
