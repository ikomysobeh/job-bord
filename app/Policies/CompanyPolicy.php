<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function view(?User $user, Company $company): bool
    {
        return true;
    }

    public function update(User $user, Company $company): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('manager') && $user->company_id === $company->id;
    }

    public function updateStatus(User $user, Company $company): bool
    {
        return $user->hasRole('super_admin');
    }
}
