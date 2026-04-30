<?php

namespace App\Services;

use App\Models\Job;
use App\Models\ScreeningQuestion;

class ScreeningQuestionService
{
    public function store(Job $job, array $data): ScreeningQuestion
    {
        return ScreeningQuestion::create([
            ...$data,
            'job_id' => $job->id,
            'tenant_id' => $job->tenant_id,
        ]);
    }

    public function update(ScreeningQuestion $question, array $data): ScreeningQuestion
    {
        $question->update($data);
        return $question->fresh();
    }

    public function destroy(ScreeningQuestion $question): void
    {
        $question->delete();
    }
}

