<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FeatureGate
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $company = app('tenant');
        $subscription = $company->activeSubscription;

        if (!$subscription) {
            return response()->json([
                'message' => 'No active subscription.',
                'upgrade_required' => true,
            ], 403);
        }

        $features = $subscription->plan->features ?? [];
        $allowed = $features[$feature] ?? false;

        if (!$allowed) {
            return response()->json([
                'message' => "Feature '{$feature}' is not available on your current plan. Please upgrade.",
                'feature' => $feature,
                'upgrade_required' => true,
            ], 403);
        }

        return $next($request);
    }
}
