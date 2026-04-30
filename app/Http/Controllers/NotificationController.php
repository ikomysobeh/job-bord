<?php

namespace App\Http\Controllers;

use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function index(Request $request): JsonResponse
    {
        $notifications = $this->notificationService->list(
            $request->user(),
            $request->only(['unread_only']),
        );

        return response()->json(NotificationResource::collection($notifications));
    }

    public function markRead(Request $request, string $id): JsonResponse
    {
        $this->notificationService->markRead($request->user(), $id);
        return response()->json(['message' => 'Notification marked as read.']);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $this->notificationService->markAllRead($request->user());
        return response()->json(['message' => 'All notifications marked as read.']);
    }
}
