<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Offer;
use App\Models\User;
use App\Notifications\OfferReleased;
use App\Notifications\OfferResponded;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OfferService
{
    public function __construct(private ApplicationStatusService $statuses) {}

    public function release(Application $application, array $data, User $actor): Offer
    {
        $this->ensureSameCompany($application->jobPosting->company_id, $actor);

        if ($application->status !== 'selected') {
            throw ValidationException::withMessages([
                'package' => 'Offers can only be released to selected candidates.',
            ]);
        }

        $offer = DB::transaction(function () use ($application, $data, $actor) {
            $offer = Offer::create([
                'application_id' => $application->id,
                'package' => $data['package'],
                'joining_date' => $data['joining_date'] ?? null,
                'status' => 'pending',
                'expires_at' => $data['expires_at'],
                'created_by' => $actor->id,
            ]);

            $this->statuses->transition($application, 'offered', $actor, viaOffer: true);

            AuditLog::record('offer.released', $offer, ['package' => $offer->package]);

            return $offer;
        });

        $application->candidateProfile->user->notify(new OfferReleased($offer));

        return $offer;
    }

    /** $response is 'accepted' or 'declined'. Only the candidate can respond. */
    public function respond(Application $application, string $response, User $actor): Offer
    {
        abort_unless(in_array($response, ['accepted', 'declined'], true), 422);
        abort_unless($application->candidateProfile->user_id === $actor->id, 403);

        $offer = $application->offer;
        abort_if($offer === null, 404);

        if ($offer->status !== 'pending' || $offer->expires_at->isPast()) {
            throw ValidationException::withMessages(['offer' => 'This offer is no longer open.']);
        }

        DB::transaction(function () use ($application, $offer, $response, $actor) {
            $offer->update(['status' => $response, 'responded_at' => now()]);

            $this->statuses->transition($application, $response, $actor, viaOffer: true);

            AuditLog::record("offer.{$response}", $offer, []);
        });

        $offer->creator->notify(new OfferResponded($offer));

        return $offer;
    }

    /** Runs hourly. Expires pending offers whose deadline has passed. */
    public function expireDue(): int
    {
        $due = Offer::with('application')
            ->where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($due as $offer) {
            DB::transaction(function () use ($offer) {
                $offer->update(['status' => 'expired']);

                $this->statuses->transition($offer->application, 'expired', null, viaOffer: true);

                AuditLog::record('offer.expired', $offer, []);
            });
        }

        return $due->count();
    }

    private function ensureSameCompany(int $jobCompanyId, User $actor): void
    {
        abort_unless($actor->isRecruiter(), 403);
        abort_unless($actor->company && $actor->company->id === $jobCompanyId, 403);
    }
}
