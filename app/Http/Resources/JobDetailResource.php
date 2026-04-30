<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobDetailResource extends JsonResource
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
            'application_deadline' => $this->application_deadline,
            'company'              => new CompanyResource($this->whenLoaded('company')),
            // correct_answer hidden from candidates via ScreeningQuestionResource role check
            'screening_questions'  => ScreeningQuestionResource::collection(
                $this->whenLoaded('screeningQuestions')
            ),
            'applications_count'   => $this->when(
                isset($this->applications_count),
                $this->applications_count
            ),
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
        ];
    }
}
