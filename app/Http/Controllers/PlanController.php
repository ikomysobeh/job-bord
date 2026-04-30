<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    public function __construct(private SubscriptionService $subscriptionService) {}

    public function index(): JsonResponse
    {
        return response()->json($this->subscriptionService->getPlans());
    }
}
