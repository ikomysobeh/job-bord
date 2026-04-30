<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'user'             => new UserResource($this->whenLoaded('user')),
            'title'            => $this->title,
            'bio'              => $this->bio,
            'skills'           => $this->skills ?? [],
            'location'         => $this->location,
            'experience_level' => $this->experience_level,
            'expected_salary'  => $this->expected_salary,
            'linkedin_url'     => $this->linkedin_url,
            'github_url'       => $this->github_url,
            'portfolio_url'    => $this->portfolio_url,
            'resume_url'       => $this->resume_path ? asset('storage/'.$this->resume_path) : null,
            'created_at'       => $this->created_at,
        ];
    }
}
