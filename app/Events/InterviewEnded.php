<?php

namespace App\Events;

use App\Models\InterviewRoom;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InterviewEnded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public InterviewRoom $room) {}

    public function broadcastOn(): array
    {
        $application = $this->room->application;
        return [
            new PrivateChannel("notifications.{$application->candidate_id}"),
            new PrivateChannel("interview.{$this->room->id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'interview.ended';
    }

    public function broadcastWith(): array
    {
        return [
            'room_id' => $this->room->id,
            'ended_at' => $this->room->ended_at,
        ];
    }
}
