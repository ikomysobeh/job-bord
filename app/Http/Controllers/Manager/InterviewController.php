<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Interview\SignalRequest;
use App\Http\Requests\Manager\InstantInterviewRequest;
use App\Http\Requests\Manager\ScheduleInterviewRequest;
use App\Models\InterviewRoom;
use App\Services\InterviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function __construct(private InterviewService $interviewService) {}

    public function index(Request $request): JsonResponse
    {
        $rooms = InterviewRoom::where('tenant_id', app('tenant')->id)
            ->with(['application.candidate'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($rooms);
    }

    public function schedule(ScheduleInterviewRequest $request): JsonResponse
    {
        $room = $this->interviewService->schedule(app('tenant'), $request->validated());
        return response()->json($room, 201);
    }

    public function instant(InstantInterviewRequest $request): JsonResponse
    {
        $room = $this->interviewService->instant(app('tenant'), $request->validated());
        return response()->json($room, 201);
    }

    public function join(Request $request, InterviewRoom $room): JsonResponse
    {
        abort_if($room->tenant_id !== app('tenant')->id, 403);
        $data = $this->interviewService->joinAsManager($room, $request->user());
        return response()->json($data);
    }

    public function end(InterviewRoom $room): JsonResponse
    {
        abort_if($room->tenant_id !== app('tenant')->id, 403);
        $room = $this->interviewService->end($room);
        return response()->json(['message' => 'Interview ended.', 'room' => $room]);
    }
}
