<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->company_id) {
            return response()->json(['message' => 'No company associated with this account.'], 403);
        }

        $company = $user->company;

        if (!$company) {
            return response()->json(['message' => 'Company not found.'], 403);
        }

        if ($company->status === 'suspended') {
            return response()->json(['message' => 'Your company account has been suspended.'], 403);
        }

        app()->instance('tenant', $company);

        return $next($request);
    }
}
