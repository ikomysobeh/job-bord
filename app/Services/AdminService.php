<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class AdminService
{
    public function dashboard(): array
    {
        return [
            'total_companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'total_candidates' => User::where('account_type', 'candidate')->count(),
            'total_jobs' => Job::withoutGlobalScopes()->count(),
            'published_jobs' => Job::withoutGlobalScopes()->where('status', 'published')->count(),
        ];
    }

    public function listCompanies(array $filters = []): LengthAwarePaginator
    {
        $query = Company::with(['subscription.plan'])->withCount(['users', 'jobs']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate(20);
    }

    public function updateCompanyStatus(Company $company, string $status, ?string $reason, User $actor): Company
    {
        $company->update(['status' => $status]);

        AuditLog::create([
            'actor_id' => $actor->id,
            'action' => "company_status_changed_to_{$status}",
            'target' => "Company:{$company->id}",
            'ip' => request()->ip(),
        ]);

        return $company->fresh();
    }

    public function impersonate(Company $company, User $actor): array
    {
        $manager = $company->users()->where('account_type', 'manager')->first();

        if (!$manager) {
            abort(404, 'No manager found for this company.');
        }

        $token = $manager->createToken('impersonation', ['*'], now()->addHour())->plainTextToken;

        AuditLog::create([
            'actor_id' => $actor->id,
            'action' => 'impersonated_company',
            'target' => "Company:{$company->id}:Manager:{$manager->id}",
            'ip' => request()->ip(),
        ]);

        return [
            'token' => $token,
            'manager' => $manager,
            'expires_at' => now()->addHour(),
        ];
    }

    public function listCandidates(array $filters = []): LengthAwarePaginator
    {
        $query = User::with('candidateProfile')
            ->withCount('applications')
            ->where('account_type', 'candidate');

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->paginate(20);
    }

    public function listAllJobs(array $filters = []): LengthAwarePaginator
    {
        $query = Job::withoutGlobalScopes()
            ->with(['company:id,name'])
            ->withCount('applications');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate(20);
    }

    public function auditLog(): LengthAwarePaginator
    {
        return AuditLog::with('actor:id,name,email')->latest()->paginate(50);
    }
}
