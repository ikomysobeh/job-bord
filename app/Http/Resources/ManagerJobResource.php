<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManagerJobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'title'                => $this->title,
            'description'          => $this->description,
            'requirements'         => $this->requirements,
            'location'             => $this->location,
            'type'                 => $this->type,
            'salary_min'           => $this->salary_min,
            'salary_max'           => $this->salary_max,
            'status'               => $this->status,
            'deadline'             => $this->deadline ? $this->deadline->format('Y-m-d') : null,
            'company'              => new CompanyResource($this->whenLoaded('company')),
            // Full screening questions including correct_answer for managers
            'screening_questions'  => ManagerScreeningQuestionResource::collection(
                $this->whenLoaded('screeningQuestions')
            ),
            'auto_reject_rules'    => AutoRejectRuleResource::collection(
                $this->whenLoaded('autoRejectRules')
            ),
            'applications_count'   => $this->when(
                isset($this->applications_count),
                $this->applications_count
            ),
            'avg_score'            => $this->avg_score !== null ? (int) round($this->avg_score) : null,
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
        ];
    }
}
