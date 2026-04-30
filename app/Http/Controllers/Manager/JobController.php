<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\StoreJobRequest;
use App\Http\Requests\Manager\UpdateJobRequest;
use App\Http\Resources\ManagerJobResource;
use App\Models\Job;
use App\Services\JobService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct(private JobService $jobService) {}

    public function index(Request $request): JsonResponse
    {
        $jobs = $this->jobService->list(app('tenant'), $request->only(['status']));
        return response()->json(ManagerJobResource::collection($jobs));
    }

    public function store(StoreJobRequest $request): JsonResponse
    {
        $job = $this->jobService->store(app('tenant'), $request->validated());
        return (new ManagerJobResource($job))->response()->setStatusCode(201);
    }

    public function show(Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        return (new ManagerJobResource($this->jobService->show($job)))->response();
    }

    public function update(UpdateJobRequest $request, Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        $job = $this->jobService->update($job, $request->validated());
        return response()->json($job);
    }

    public function publish(Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        $job = $this->jobService->publish($job);
        return response()->json(['message' => 'Job published successfully.', 'job' => $job]);
    }

    public function close(Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        $job = $this->jobService->close($job);
        return response()->json(['message' => 'Job closed.', 'job' => $job]);
    }

    public function destroy(Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        $this->jobService->destroy($job);
        return response()->json(['message' => 'Job deleted.']);
    }

    private function authorizeTenantJob(Job $job): void
    {
        abort_if($job->tenant_id !== app('tenant')->id, 403, 'Access denied.');
    }
}
