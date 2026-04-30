<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CandidateProfileResource;
use App\Services\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function __construct(private AdminService $adminService) {}

    public function index(Request $request): JsonResponse
    {
        $candidates = $this->adminService->listCandidates($request->only(['search']));
        return response()->json($candidates);
    }
}
