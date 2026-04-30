<?php

namespace App\Events;

use App\Models\InterviewRoom;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InterviewScheduled
{
    use Dispatchable, SerializesModels;

    public function __construct(public InterviewRoom $room) {}
}
