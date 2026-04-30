<?php

namespace App\Listeners;

use App\Events\ApplicationStatusChanged;
use App\Events\ApplicationViewed;
use App\Events\InterviewEnded;
use App\Events\InterviewInstantStarted;
use App\Events\InterviewScheduled;
use App\Notifications\ApplicationStatusChangedNotification;
use App\Notifications\ApplicationViewedNotification;
use App\Notifications\InterviewScheduledNotification;

class SendCandidateApplicationNotification
{
    public function handle(ApplicationViewed|ApplicationStatusChanged|InterviewScheduled|InterviewInstantStarted|InterviewEnded $event): void
    {
        match (true) {
            $event instanceof ApplicationViewed => $this->handleViewed($event),
            $event instanceof ApplicationStatusChanged => $this->handleStatusChanged($event),
            $event instanceof InterviewScheduled => $this->handleInterviewScheduled($event),
            default => null,
        };
    }

    private function handleViewed(ApplicationViewed $event): void
    {
        $candidate = $event->application->candidate;
        if ($candidate) {
            $candidate->notify(new ApplicationViewedNotification($event->application));
        }
    }

    private function handleStatusChanged(ApplicationStatusChanged $event): void
    {
        $candidate = $event->application->candidate;
        if ($candidate) {
            $candidate->notify(new ApplicationStatusChangedNotification($event->application, $event->newStatus));
        }
    }

    private function handleInterviewScheduled(InterviewScheduled $event): void
    {
        $candidate = $event->room->application->candidate;
        if ($candidate) {
            $candidate->notify(new InterviewScheduledNotification($event->room));
        }
    }
}
