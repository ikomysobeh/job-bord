<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChangedNotification extends Notification
{

    public function __construct(
        private Application $application,
        private string $newStatus,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'application_status_changed',
            'message' => $this->getMessage(),
            'application_id' => $this->application->id,
            'job_title' => $this->application->job->title,
            'new_status' => $this->newStatus,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Application Update: ' . $this->application->job->title)
            ->greeting("Hello {$notifiable->name}!")
            ->line($this->getMessage())
            ->action('View Application', config('app.frontend_url') . '/candidate/applications/' . $this->application->id);
    }

    private function getMessage(): string
    {
        return match ($this->newStatus) {
            'shortlisted' => "Great news! You've been shortlisted for {$this->application->job->title}.",
            'rejected' => "Unfortunately, your application for {$this->application->job->title} was not successful.",
            'hired' => "Congratulations! You've been hired for {$this->application->job->title}!",
            default => "Your application status for {$this->application->job->title} has been updated to: {$this->newStatus}.",
        };
    }
}
