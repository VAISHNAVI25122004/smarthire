<?php

namespace App\Notifications;

use App\Models\Offer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OfferResponded extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Offer $offer) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    private function headline(): string
    {
        $application = $this->offer->application;
        $candidate = $application->candidateProfile->user->name;
        $job = $application->jobPosting->title;
        $verb = $this->offer->status === 'accepted' ? 'accepted' : 'declined';

        return "{$candidate} has {$verb} the offer for {$job}.";
    }

    private function url(): string
    {
        return route('recruiter.job-postings.applications', $this->offer->application->jobPosting);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Offer response: ' . $this->offer->application->jobPosting->title)
            ->greeting("Hello {$notifiable->name},")
            ->line($this->headline())
            ->action('View applicants', $this->url());
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->headline(),
            'url' => $this->url(),
        ];
    }
}