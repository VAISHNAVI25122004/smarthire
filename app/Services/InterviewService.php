<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Interview;
use App\Models\InterviewScorecard;
use App\Models\User;
use App\Notifications\InterviewNotification;
use Illuminate\Validation\ValidationException;

class InterviewService
{
    public function __construct(private ApplicationStatusService $statuses) {}

    public function schedule(Application $application, array $data, User $actor): Interview
    {
        $this->ensureSameCompany($application->jobPosting->company_id, $actor);

        if (! in_array($application->status, ['shortlisted', 'interview'], true)) {
            throw ValidationException::withMessages([
                'round_name' => 'Interviews can only be scheduled for shortlisted candidates.',
            ]);
        }

        $interview = Interview::create([
            'application_id' => $application->id,
            'round_name' => $data['round_name'],
            'scheduled_at' => $data['scheduled_at'],
            'mode' => $data['mode'],
            'location' => $data['location'] ?? null,
            'status' => 'scheduled',
            'created_by' => $actor->id,
        ]);

        AuditLog::record('interview.scheduled', $interview, [
            'application_id' => $application->id,
            'round_name' => $interview->round_name,
        ]);

        if ($application->status === 'shortlisted') {
            $this->statuses->transition($application, 'interview', $actor);
        }

        $this->notifyCandidate($interview, 'scheduled');

        return $interview;
    }

    public function reschedule(Interview $interview, array $data, User $actor): Interview
    {
        $this->ensureSameCompany($interview->application->jobPosting->company_id, $actor);
        $this->ensureScheduled($interview);

        $interview->forceFill([
            'scheduled_at' => $data['scheduled_at'],
            'mode' => $data['mode'],
            'location' => $data['location'] ?? null,
            'reminded_at' => null, // The candidate gets a fresh reminder for the new time.
        ])->save();

        AuditLog::record('interview.rescheduled', $interview, [
            'scheduled_at' => $interview->scheduled_at->toIso8601String(),
        ]);

        $this->notifyCandidate($interview, 'rescheduled');

        return $interview;
    }

    public function cancel(Interview $interview, User $actor): Interview
    {
        $this->ensureSameCompany($interview->application->jobPosting->company_id, $actor);
        $this->ensureScheduled($interview);

        $interview->update(['status' => 'cancelled']);

        AuditLog::record('interview.cancelled', $interview, []);

        $this->notifyCandidate($interview, 'cancelled');

        return $interview;
    }

    public function addScorecard(Interview $interview, array $data, User $actor): InterviewScorecard
    {
        $this->ensureSameCompany($interview->application->jobPosting->company_id, $actor);

        abort_if($interview->status === 'cancelled', 422, 'This interview was cancelled.');

        $card = InterviewScorecard::updateOrCreate(
            ['interview_id' => $interview->id, 'user_id' => $actor->id],
            [
                'rating' => $data['rating'],
                'recommendation' => $data['recommendation'],
                'notes' => $data['notes'] ?? null,
            ],
        );

        AuditLog::record('scorecard.saved', $interview, [
            'rating' => $card->rating,
            'recommendation' => $card->recommendation,
        ]);

        return $card;
    }

    private function notifyCandidate(Interview $interview, string $action): void
    {
        $interview->application->candidateProfile->user->notify(new InterviewNotification($interview, $action));
    }

    private function ensureScheduled(Interview $interview): void
    {
        abort_unless($interview->status === 'scheduled', 422, 'Only scheduled interviews can be changed.');
    }

    private function ensureSameCompany(int $jobCompanyId, User $actor): void
    {
        abort_unless($actor->isRecruiter(), 403);
        abort_unless($actor->company && $actor->company->id === $jobCompanyId, 403);
    }
}
