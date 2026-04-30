<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePlanRequest;
use App\Http\Resources\SubscriptionPlanResource;
use App\Models\SubscriptionPlan;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(SubscriptionPlanResource::collection(SubscriptionPlan::all()));
    }

    public function update(UpdatePlanRequest $request, SubscriptionPlan $plan): JsonResponse
    {
        $plan->update($request->validated());
        return response()->json([
            'message' => 'Plan updated.',
            'plan'    => new SubscriptionPlanResource($plan->fresh()),
        ]);
    }
}
