<?php

namespace App\Notifications;

use App\Models\Offer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OfferReleased extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Offer $offer) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    private function headline(): string
    {
        $job = $this->offer->application->jobPosting->title;
        $deadline = $this->offer->expires_at->format('d M Y, H:i');

        return "You have received an offer for {$job}. Respond by {$deadline}.";
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Offer for ' . $this->offer->application->jobPosting->title)
            ->greeting("Hello {$notifiable->name},")
            ->line($this->headline())
            ->line("Package: {$this->offer->package}")
            ->action('View your application', route('candidate.applications.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->headline(),
            'url' => route('candidate.applications.index'),
        ];
    }
}