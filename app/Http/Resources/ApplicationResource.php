<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'status'         => $this->status,
            'match_score'    => $this->match_score,
            'match_breakdown'=> $this->when(
                $request->user()?->hasRole(['super_admin', 'manager']),
                $this->match_breakdown
            ),
            'cover_letter'   => $this->cover_letter,
            'viewed_at'      => $this->viewed_at,
            'job'            => new JobResource($this->whenLoaded('job')),
            'candidate'      => new CandidateProfileResource($this->whenLoaded('candidate')),
            'answers'        => ApplicationAnswerResource::collection($this->whenLoaded('answers')),
            'created_at'     => $this->created_at,
            'updated_at'     => $this->updated_at,
        ];
    }
}
