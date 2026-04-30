<?php

namespace App\Services;

use App\Events\ApplicationStatusChanged;
use App\Events\ApplicationViewed;
use App\Models\Application;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ManagerApplicationService
{
    public function list(Company $company, ?int $jobId = null, array $filters = [], string $sortBy = 'match_score', string $sortDir = 'desc'): LengthAwarePaginator
    {
        $allowedSorts = ['match_score', 'created_at'];
        $sortBy  = in_array($sortBy, $allowedSorts) ? $sortBy : 'match_score';
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        $query = Application::withoutGlobalScopes()
            ->with(['candidate:id,name,email', 'job:id,title'])
            ->where('tenant_id', $company->id)
            ->orderBy($sortBy, $sortDir);

        if ($jobId) {
            $query->where('job_id', $jobId);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate(20);
    }

    public function show(Application $application): Application
    {
        if ($application->status === 'pending') {
            $application->update(['status' => 'viewed']);
            event(new ApplicationViewed($application));
        }

        return $application->load(['candidate.candidateProfile', 'answers.question', 'job', 'interviewRoom']);
    }

    public function updateStatus(Application $application, string $status): Application
    {
        $application->update(['status' => $status]);

        event(new ApplicationStatusChanged($application, $status));

        return $application->fresh();
    }
}
