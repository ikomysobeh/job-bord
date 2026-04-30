<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\InterviewRoom;
use App\Services\InterviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function __construct(private InterviewService $interviewService) {}

    public function join(Request $request, InterviewRoom $room): JsonResponse
    {
        abort_if($room->status === 'ended', 410, 'This interview has already ended.');
        abort_if($room->application->candidate_id !== $request->user()->id, 403, 'You are not the candidate for this interview.');

        $data = $this->interviewService->joinAsCandidate($room, $request->user());

        return response()->json($data);
    }
}
