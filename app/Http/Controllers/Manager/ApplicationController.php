<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\UpdateApplicationStatusRequest;
use App\Http\Resources\ManagerApplicationResource;
use App\Models\Application;
use App\Services\AiInterviewQuestionService;
use App\Services\ManagerApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct(private ManagerApplicationService $applicationService) {}

    public function index(Request $request): JsonResponse
    {
        $applications = $this->applicationService->list(
            app('tenant'),
            $request->integer('job_id') ?: null,
            $request->only(['status']),
            $request->input('sort_by', 'match_score'),
            $request->input('sort_dir', 'desc'),
        );

        return response()->json(ManagerApplicationResource::collection($applications));
    }

    public function show(Application $application): JsonResponse
    {
        abort_if($application->tenant_id !== app('tenant')->id, 403);
        $application = $this->applicationService->show($application);
        return (new ManagerApplicationResource($application))->response();
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): JsonResponse
    {
        abort_if($application->tenant_id !== app('tenant')->id, 403);
        $application = $this->applicationService->updateStatus($application, $request->validated()['status']);
        return response()->json(['message' => 'Status updated.', 'application' => new ManagerApplicationResource($application)]);
    }

    public function generateInterviewQuestions(Application $application, AiInterviewQuestionService $service): JsonResponse
    {
        abort_if($application->tenant_id !== app('tenant')->id, 403);

        $application->loadMissing(['job', 'candidate.candidateProfile', 'answers.screeningQuestion']);

        $questions = $service->generate($application);

        if ($questions === null) {
            return response()->json(['message' => 'AI generation failed. Please try again.'], 503);
        }

        // Persist on the interview room if one exists
        if ($application->interviewRoom) {
            $application->interviewRoom->update(['ai_suggested_questions' => $questions]);
        }

        return response()->json(['questions' => $questions]);
    }
}
