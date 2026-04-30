<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImpersonationController extends Controller
{
    public function __construct(private AdminService $adminService) {}

    public function impersonate(Company $company, Request $request): JsonResponse
    {
        $result = $this->adminService->impersonate($company, $request->user());
        return response()->json($result);
    }
}
