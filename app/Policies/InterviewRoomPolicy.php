<?php

namespace App\Policies;

use App\Models\InterviewRoom;
use App\Models\User;

class InterviewRoomPolicy
{
    public function join(User $user, InterviewRoom $room): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $user->company_id === $room->application->job->tenant_id;
        }

        // candidate
        return $room->application->candidate?->user_id === $user->id;
    }

    public function end(User $user, InterviewRoom $room): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('manager') && $user->company_id === $room->application->job->tenant_id;
    }
}
