<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    public function __construct(private AdminService $adminService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->adminService->auditLog());
    }
}
