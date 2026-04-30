<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(?User $user, Job $job): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['manager', 'super_admin']);
    }

    public function update(User $user, Job $job): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('manager') && $user->company_id === $job->tenant_id;
    }

    public function delete(User $user, Job $job): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('manager') && $user->company_id === $job->tenant_id;
    }

    public function publish(User $user, Job $job): bool
    {
        return $this->update($user, $job);
    }
}
