<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $company = app('tenant');

        $activeJobs = Job::withoutGlobalScopes()
            ->where('tenant_id', $company->id)
            ->where('status', 'published')
            ->count();

        $totalApplications = \App\Models\Application::withoutGlobalScopes()
            ->where('tenant_id', $company->id)
            ->count();

        $pendingApplications = \App\Models\Application::withoutGlobalScopes()
            ->where('tenant_id', $company->id)
            ->where('status', 'pending')
            ->count();

        $recentApplications = \App\Models\Application::withoutGlobalScopes()
            ->with(['candidate:id,name,email', 'job:id,title'])
            ->where('tenant_id', $company->id)
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'active_jobs' => $activeJobs,
            'total_applications' => $totalApplications,
            'pending_applications' => $pendingApplications,
            'recent_applications' => $recentApplications,
            'subscription' => $company->load('subscription.plan')->subscription,
        ]);
    }
}
