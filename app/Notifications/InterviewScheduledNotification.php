<?php

namespace App\Notifications;

use App\Models\InterviewRoom;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InterviewScheduledNotification extends Notification
{

    public function __construct(private InterviewRoom $room) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'interview_scheduled',
            'message' => "Interview scheduled for {$this->room->application->job->title} on {$this->room->scheduled_at?->format('M j, Y g:i A')}",
            'room_id' => $this->room->id,
            'channel_name' => $this->room->channel_name,
            'scheduled_at' => $this->room->scheduled_at,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Interview Scheduled: ' . $this->room->application->job->title)
            ->greeting("Hello {$notifiable->name}!")
            ->line("An interview has been scheduled for your application to {$this->room->application->job->title}.")
            ->line("Scheduled for: " . $this->room->scheduled_at?->format('M j, Y g:i A'))
            ->action('Join Interview', config('app.frontend_url') . '/candidate/interviews/' . $this->room->id . '/join');
    }
}
