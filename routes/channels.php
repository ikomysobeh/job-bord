<?php

use App\Models\InterviewRoom;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/

// Private user notification channel — only the authenticated user may subscribe
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Private per-user notifications channel
Broadcast::channel('notifications.{userId}', function ($user, int $userId) {
    return $user->id === $userId;
});

// Private interview room channel — manager (same company) or candidate (owns application)
Broadcast::channel('interview.{channelName}', function ($user, string $channelName) {
    $room = InterviewRoom::where('channel_name', 'interview.' . $channelName)
        ->with('application.candidate', 'application.job')
        ->first();

    if (! $room) {
        return false;
    }

    if ($user->hasRole('super_admin')) {
        return true;
    }

    if ($user->hasRole('manager')) {
        return $user->company_id === $room->application->job->tenant_id;
    }

    // candidate — Application::candidate() returns User (candidate_id is users.id)
    return (int) $room->application->candidate?->id === (int) $user->id;
});

// Presence channel — track who's in the interview room (for participant list)
Broadcast::channel('presence-interview.{channelName}', function ($user, string $channelName) {
    $room = InterviewRoom::where('channel_name', 'interview.' . $channelName)
        ->with('application.candidate', 'application.job')
        ->first();

    if (! $room) {
        return false;
    }

    $allowed = false;

    if ($user->hasRole('super_admin')) {
        $allowed = true;
    } elseif ($user->hasRole('manager')) {
        $allowed = $user->company_id === $room->application->job->tenant_id;
    } else {
        $allowed = (int) $room->application->candidate?->id === (int) $user->id;
    }

    if (! $allowed) {
        return false;
    }

    return ['id' => $user->id, 'name' => $user->name];
});
