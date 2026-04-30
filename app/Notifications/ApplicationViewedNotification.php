<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Notifications\Notification;

class ApplicationViewedNotification extends Notification
{

    public function __construct(private Application $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'application_viewed',
            'message' => "Your application for {$this->application->job->title} was viewed by the company.",
            'application_id' => $this->application->id,
            'job_title' => $this->application->job->title,
        ];
    }
}
