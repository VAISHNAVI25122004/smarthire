<?php

namespace App\Console\Commands;

use App\Models\Interview;
use App\Notifications\InterviewNotification;
use Illuminate\Console\Command;

class SendInterviewReminders extends Command
{
    protected $signature = 'interviews:send-reminders';

    protected $description = 'Remind candidates about interviews starting in the next 24 hours';

    public function handle(): int
    {
        $interviews = Interview::with('application.candidateProfile.user', 'application.jobPosting')
            ->where('status', 'scheduled')
            ->whereNull('reminded_at')
            ->whereBetween('scheduled_at', [now(), now()->addDay()])
            ->get();

        foreach ($interviews as $interview) {
            $interview->application->candidateProfile->user
                ->notify(new InterviewNotification($interview, 'reminder'));

            $interview->forceFill(['reminded_at' => now()])->save();
        }

        $this->info("Sent {$interviews->count()} reminder(s).");

        return self::SUCCESS;
    }
}
