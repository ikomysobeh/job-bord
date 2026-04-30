<?php

namespace App\Listeners;

use App\Events\ApplicationSubmitted;
use App\Notifications\ApplicationSubmittedNotification;

class SendManagerApplicationNotification
{
    public function handle(ApplicationSubmitted $event): void
    {
        $application = $event->application->load(['job.company.users', 'candidate']);
        $company = $application->job->company;

        foreach ($company->users()->where('account_type', 'manager')->get() as $manager) {
            $manager->notify(new ApplicationSubmittedNotification($application));
        }
    }
}
