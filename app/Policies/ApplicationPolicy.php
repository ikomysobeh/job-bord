<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $user->company_id === $application->job->tenant_id;
        }

        // candidate owns the application
        return $user->hasRole('candidate') && $application->candidate?->user_id === $user->id;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('manager') && $user->company_id === $application->job->tenant_id;
    }
}
