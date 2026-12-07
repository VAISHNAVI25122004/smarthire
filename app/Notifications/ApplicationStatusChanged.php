<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private Application $application,
        private string $newStatus,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $job = $this->application->jobPosting;
        $status = ucfirst($this->newStatus);

        return (new MailMessage)
            ->subject("Update on your application for {$job->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your application for {$job->title} at {$job->company->name} is now: {$status}.")
            ->line('Log in to SmartHire to see your application history.');
    }

    public function toArray(object $notifiable): array
    {
        $job = $this->application->jobPosting;
        $status = ucfirst($this->newStatus);

        return [
            'message' => "Your application for {$job->title} is now: {$status}.",
            'url' => route('candidate.applications.index'),
        ];
    }
}
