<?php

namespace App\Http\Middleware;

use App\Models\Job;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionCheck
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $company = app('tenant');
        $subscription = $company->activeSubscription;

        if (!$subscription) {
            return response()->json([
                'message' => 'No active subscription. Please subscribe to a plan.',
                'upgrade_required' => true,
            ], 403);
        }

        $plan = $subscription->plan;
        $features = $plan->features;

        // Handle count-based feature: max_active_jobs
        if ($feature === 'max_active_jobs') {
            $limit = $features['max_active_jobs'] ?? 0;

            if ($limit !== -1) {
                $currentCount = Job::withoutGlobalScopes()
                    ->where('tenant_id', $company->id)
                    ->where('status', 'published')
                    ->count();

                if ($currentCount >= $limit) {
                    return response()->json([
                        'message' => "You've reached the active job limit ({$limit}) for your plan. Please upgrade.",
                        'upgrade_required' => true,
                        'limit' => $limit,
                        'current' => $currentCount,
                    ], 403);
                }
            }

            return $next($request);
        }

        // Handle boolean feature flags
        $value = $features[$feature] ?? false;

        if ($value === false) {
            return response()->json([
                'message' => "Your current plan does not support this feature. Please upgrade.",
                'feature' => $feature,
                'upgrade_required' => true,
            ], 403);
        }

        return $next($request);
    }
}
