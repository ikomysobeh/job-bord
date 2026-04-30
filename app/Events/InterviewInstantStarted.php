<?php

namespace App\Events;

use App\Models\InterviewRoom;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InterviewInstantStarted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public InterviewRoom $room) {}

    public function broadcastOn(): array
    {
        $candidateId = $this->room->application->candidate_id;
        return [new PrivateChannel("notifications.{$candidateId}")];
    }

    public function broadcastAs(): string
    {
        return 'interview.instant.started';
    }

    public function broadcastWith(): array
    {
        return [
            'room_id' => $this->room->id,
            'channel_name' => $this->room->channel_name,
            'message' => 'An interviewer is ready to meet with you now!',
        ];
    }
}
