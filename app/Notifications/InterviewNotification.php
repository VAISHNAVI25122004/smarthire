<?php

namespace App\Notifications;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InterviewNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /** $action is one of: scheduled, rescheduled, cancelled, reminder */
    public function __construct(private Interview $interview, private string $action) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    private function headline(): string
    {
        $job = $this->interview->application->jobPosting;
        $round = $this->interview->round_name;
        $when = $this->interview->scheduled_at->format('d M Y, H:i');

        return match ($this->action) {
            'scheduled' => "{$round} for {$job->title} is scheduled on {$when}.",
            'rescheduled' => "{$round} for {$job->title} has moved to {$when}.",
            'cancelled' => "{$round} for {$job->title} has been cancelled.",
            'reminder' => "Reminder: {$round} for {$job->title} is at {$when}.",
            default => "Update on {$round} for {$job->title}.",
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mode = $this->interview->mode === 'online' ? 'Online' : 'On site';
        $location = $this->interview->location ? " · {$this->interview->location}" : '';

        return (new MailMessage)
            ->subject('Interview update: ' . $this->interview->application->jobPosting->title)
            ->greeting("Hello {$notifiable->name},")
            ->line($this->headline())
            ->line("Mode: {$mode}{$location}")
            ->action('View your applications', route('candidate.applications.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->headline(),
            'url' => route('candidate.applications.index'),
        ];
    }
}