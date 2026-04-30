<?php

namespace App\Services;

use App\Events\InterviewEnded;
use App\Events\InterviewInstantStarted;
use App\Events\InterviewScheduled;
use App\Models\Application;
use App\Models\Company;
use App\Models\InterviewRoom;
use App\Models\User;
use Illuminate\Support\Str;

class InterviewService
{
    public function schedule(Company $company, array $data): InterviewRoom
    {
        $application = Application::withoutGlobalScopes()
            ->where('id', $data['application_id'])
            ->where('tenant_id', $company->id)
            ->firstOrFail();

        $room = InterviewRoom::create([
            'application_id' => $application->id,
            'tenant_id' => $company->id,
            'type' => 'scheduled',
            'status' => 'pending',
            'channel_name' => 'interview.' . Str::uuid(),
            'scheduled_at' => $data['scheduled_at'],
            'notes' => $data['notes'] ?? null,
        ]);

        event(new InterviewScheduled($room));

        return $room->load('application.candidate');
    }

    public function instant(Company $company, array $data): InterviewRoom
    {
        $application = Application::withoutGlobalScopes()
            ->where('id', $data['application_id'])
            ->where('tenant_id', $company->id)
            ->firstOrFail();

        $room = InterviewRoom::create([
            'application_id' => $application->id,
            'tenant_id' => $company->id,
            'type' => 'instant',
            'status' => 'active',
            'channel_name' => 'interview.' . Str::uuid(),
            'started_at' => now(),
        ]);

        event(new InterviewInstantStarted($room));

        return $room->load('application.candidate');
    }

    public function joinAsManager(InterviewRoom $room, User $manager): array
    {
        if ($room->status === 'ended') {
            abort(410, 'This interview has already ended.');
        }

        return [
            'room_id' => $room->id,
            'channel_name' => $room->channel_name,
            'status' => $room->status,
        ];
    }

    public function joinAsCandidate(InterviewRoom $room, User $candidate): array
    {
        if ($room->status === 'ended') {
            abort(410, 'This interview has already ended.');
        }

        $application = $room->application;
        if ($application->candidate_id !== $candidate->id) {
            abort(403, 'You are not the candidate for this interview.');
        }

        if ($room->status === 'pending') {
            $room->update(['status' => 'active', 'started_at' => now()]);
        }

        return [
            'room_id' => $room->id,
            'channel_name' => $room->channel_name,
            'status' => $room->status,
        ];
    }

    public function end(InterviewRoom $room): InterviewRoom
    {
        $room->update([
            'status' => 'ended',
            'ended_at' => now(),
        ]);

        event(new InterviewEnded($room));

        return $room->fresh();
    }
}
