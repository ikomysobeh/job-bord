<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobResource;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct(private AdminService $adminService) {}

    public function index(Request $request): JsonResponse
    {
        $jobs = $this->adminService->listAllJobs($request->only(['status']));
        return response()->json(JobResource::collection($jobs));
    }
}
