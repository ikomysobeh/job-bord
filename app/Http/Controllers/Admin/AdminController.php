<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCompanyStatusRequest;
use App\Http\Requests\Admin\UpdatePlanRequest;
use App\Models\Company;
use App\Models\SubscriptionPlan;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(private AdminService $adminService) {}

    public function dashboard(): JsonResponse
    {
        return response()->json($this->adminService->dashboard());
    }

    public function listCompanies(Request $request): JsonResponse
    {
        return response()->json($this->adminService->listCompanies($request->only(['status', 'search'])));
    }

    public function updateCompanyStatus(UpdateCompanyStatusRequest $request, Company $company): JsonResponse
    {
        $company = $this->adminService->updateCompanyStatus(
            $company,
            $request->validated()['status'],
            $request->validated()['reason'] ?? null,
            $request->user(),
        );

        return response()->json(['message' => 'Company status updated.', 'company' => $company]);
    }

    public function impersonate(Company $company, Request $request): JsonResponse
    {
        $result = $this->adminService->impersonate($company, $request->user());
        return response()->json($result);
    }

    public function listCandidates(Request $request): JsonResponse
    {
        return response()->json($this->adminService->listCandidates($request->only(['search'])));
    }

    public function listAllJobs(Request $request): JsonResponse
    {
        return response()->json($this->adminService->listAllJobs($request->only(['status'])));
    }

    public function auditLog(): JsonResponse
    {
        return response()->json($this->adminService->auditLog());
    }

    public function updatePlan(UpdatePlanRequest $request, SubscriptionPlan $plan): JsonResponse
    {
        $plan->update($request->validated());
        return response()->json(['message' => 'Plan updated.', 'plan' => $plan->fresh()]);
    }

    public function listPlans(): JsonResponse
    {
        return response()->json(SubscriptionPlan::all());
    }
}
