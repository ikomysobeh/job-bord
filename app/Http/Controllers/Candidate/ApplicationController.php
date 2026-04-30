<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\ApplyJobRequest;
use App\Models\Application;
use App\Models\Job;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct(private ApplicationService $applicationService) {}

    public function store(ApplyJobRequest $request): JsonResponse
    {
        $job = Job::findOrFail($request->validated()['job_id']);
        abort_if($job->status !== 'published', 404, 'Job not found.');

        $application = $this->applicationService->apply(
            $request->user(),
            $job,
            $request->validated(),
            $request->file('resume'),
        );

        return response()->json([
            'message' => 'Application submitted successfully.',
            'application' => $application,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $applications = $this->applicationService->list($request->user());
        return response()->json($applications);
    }

    public function show(Request $request, Application $application): JsonResponse
    {
        $application = $this->applicationService->show($request->user(), $application);
        return response()->json($application);
    }
}
