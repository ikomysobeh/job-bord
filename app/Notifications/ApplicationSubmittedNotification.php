<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationSubmittedNotification extends Notification
{

    public function __construct(private Application $application) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'application_submitted',
            'message' => "{$this->application->candidate->name} applied to {$this->application->job->title}",
            'application_id' => $this->application->id,
            'job_title' => $this->application->job->title,
            'candidate_name' => $this->application->candidate->name,
            'match_score' => $this->application->match_score,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Application: ' . $this->application->job->title)
            ->greeting("Hello {$notifiable->name}!")
            ->line("{$this->application->candidate->name} has applied to your job posting: {$this->application->job->title}")
            ->line("Match Score: {$this->application->match_score}%")
            ->action('Review Application', config('app.frontend_url') . '/manager/applications/' . $this->application->id);
    }
}
