<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewApplicationReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Application $application) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $job = $this->application->jobPosting;
        $candidate = $this->application->candidateProfile->user;

        return (new MailMessage)
            ->subject("New application for {$job->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$candidate->name} applied for {$job->title}.")
            ->action('Review applicants', route('recruiter.job-postings.applications', $job))
            ->line('Review the resume and move the applicant through the pipeline.');
    }

    public function toArray(object $notifiable): array
    {
        $job = $this->application->jobPosting;
        $candidate = $this->application->candidateProfile->user;

        return [
            'message' => "{$candidate->name} applied for {$job->title}.",
            'url' => route('recruiter.job-postings.applications', $job),
        ];
    }
}
