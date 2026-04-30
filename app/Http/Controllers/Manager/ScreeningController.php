<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\StoreAutoRejectRuleRequest;
use App\Http\Requests\Manager\StoreScreeningQuestionRequest;
use App\Http\Requests\Manager\UpdateScreeningQuestionRequest;
use App\Models\AutoRejectRule;
use App\Models\Job;
use App\Models\ScreeningQuestion;
use App\Services\AutoRejectRuleService;
use App\Services\ScreeningQuestionService;
use Illuminate\Http\JsonResponse;

class ScreeningController extends Controller
{
    public function __construct(
        private ScreeningQuestionService $questionService,
        private AutoRejectRuleService $ruleService,
    ) {}

    public function indexQuestions(Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        return response()->json($job->screeningQuestions);
    }

    public function storeQuestion(StoreScreeningQuestionRequest $request, Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        $question = $this->questionService->store($job, $request->validated());
        return response()->json($question, 201);
    }

    public function updateQuestion(UpdateScreeningQuestionRequest $request, Job $job, ScreeningQuestion $question): JsonResponse
    {
        $this->authorizeTenantJob($job);
        abort_if($question->job_id !== $job->id, 403);
        $question = $this->questionService->update($question, $request->validated());
        return response()->json($question);
    }

    public function destroyQuestion(Job $job, ScreeningQuestion $question): JsonResponse
    {
        $this->authorizeTenantJob($job);
        abort_if($question->job_id !== $job->id, 403);
        $this->questionService->destroy($question);
        return response()->json(['message' => 'Question deleted.']);
    }

    public function indexRules(Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        return response()->json($job->autoRejectRules->load('question'));
    }

    public function storeRule(StoreAutoRejectRuleRequest $request, Job $job): JsonResponse
    {
        $this->authorizeTenantJob($job);
        $rule = $this->ruleService->store($job, $request->validated());
        return response()->json($rule, 201);
    }

    public function destroyRule(Job $job, AutoRejectRule $rule): JsonResponse
    {
        $this->authorizeTenantJob($job);
        abort_if($rule->job_id !== $job->id, 403);
        $this->ruleService->destroy($rule);
        return response()->json(['message' => 'Rule deleted.']);
    }

    private function authorizeTenantJob(Job $job): void
    {
        abort_if($job->tenant_id !== app('tenant')->id, 403, 'Access denied.');
    }
}
