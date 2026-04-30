<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Job;
use Illuminate\Database\Eloquent\Collection;

class JobService
{
    public function list(Company $company, array $filters = []): Collection
    {
        $query = Job::withoutGlobalScopes()
            ->where('tenant_id', $company->id)
            ->withCount('applications')
            ->withAvg('applications as avg_score', 'match_score');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->get();
    }

    public function store(Company $company, array $data): Job
    {
        return Job::withoutGlobalScopes()->create([
            ...$data,
            'tenant_id' => $company->id,
            'status' => 'draft',
        ]);
    }

    public function show(Job $job): Job
    {
        return $job->load(['screeningQuestions', 'autoRejectRules', 'company']);
    }

    public function update(Job $job, array $data): Job
    {
        $job->update($data);
        return $job->fresh();
    }

    public function publish(Job $job): Job
    {
        if ($job->screeningQuestions()->count() === 0) {
            abort(422, 'Cannot publish a job without screening questions.');
        }

        $job->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return $job->fresh();
    }

    public function close(Job $job): Job
    {
        $job->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return $job->fresh();
    }

    public function destroy(Job $job): void
    {
        if ($job->applications()->count() > 0) {
            abort(422, 'Cannot delete a job that has received applications.');
        }

        $job->delete();
    }
}
