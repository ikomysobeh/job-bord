<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class InterviewInstantNotification extends Notification
{

    public function __construct(
        public readonly string $channelName,
        public readonly string $jobTitle,
        public readonly string $managerName,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'         => 'instant_interview_started',
            'job_title'    => $this->jobTitle,
            'manager_name' => $this->managerName,
            'channel'      => $this->channelName,
            'message'      => "{$this->managerName} has started an instant interview for \"{$this->jobTitle}\". Join now!",
        ];
    }
}
