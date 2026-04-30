<?php

namespace App\Services;

use App\Models\AutoRejectRule;
use App\Models\Job;

class AutoRejectRuleService
{
    public function store(Job $job, array $data): AutoRejectRule
    {
        return AutoRejectRule::create([
            ...$data,
            'job_id' => $job->id,
        ]);
    }

    public function update(AutoRejectRule $rule, array $data): AutoRejectRule
    {
        $rule->update($data);
        return $rule->fresh();
    }

    public function destroy(AutoRejectRule $rule): void
    {
        $rule->delete();
    }
}
