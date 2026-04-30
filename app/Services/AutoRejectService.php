<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AutoRejectRule;
use App\Models\Job;

class AutoRejectService
{
    public function evaluate(Application $application, Job $job): bool
    {
        $rules = AutoRejectRule::where('job_id', $job->id)->with('question')->get();

        if ($rules->isEmpty()) {
            return false;
        }

        $answersMap = $application->answers->keyBy('question_id');

        foreach ($rules as $rule) {
            $answer = $answersMap->get($rule->question_id);
            if (!$answer) {
                continue;
            }

            $candidateValue = trim($answer->answer);
            $ruleValue = trim($rule->value);

            $triggered = match ($rule->condition) {
                'equals' => strtolower($candidateValue) === strtolower($ruleValue),
                'not_equals' => strtolower($candidateValue) !== strtolower($ruleValue),
                'less_than' => is_numeric($candidateValue) && is_numeric($ruleValue) && (float) $candidateValue < (float) $ruleValue,
                'greater_than' => is_numeric($candidateValue) && is_numeric($ruleValue) && (float) $candidateValue > (float) $ruleValue,
                default => false,
            };

            if ($triggered) {
                return true;
            }
        }

        return false;
    }
}
