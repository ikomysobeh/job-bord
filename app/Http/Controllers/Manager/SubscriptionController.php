<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\SubscribeRequest;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $subscriptionService) {}

    public function subscribe(SubscribeRequest $request): JsonResponse
    {
        $checkoutUrl = $this->subscriptionService->subscribe(app('tenant'), $request->validated());
        return response()->json(['checkout_url' => $checkoutUrl]);
    }

    public function show(): JsonResponse
    {
        $subscription = $this->subscriptionService->show(app('tenant'));
        return response()->json($subscription);
    }

    public function cancel(): JsonResponse
    {
        $this->subscriptionService->cancel(app('tenant'));
        return response()->json(['message' => 'Subscription cancelled.']);
    }

    public function portal(): JsonResponse
    {
        try {
            $url = $this->subscriptionService->billingPortalUrl(app('tenant'));
            return response()->json(['url' => $url]);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function webhook(Request $request): JsonResponse
    {
        // Verify Stripe signature in production
        $payload = $request->all();
        $this->subscriptionService->handleWebhook($payload);
        return response()->json(['received' => true]);
    }
}
