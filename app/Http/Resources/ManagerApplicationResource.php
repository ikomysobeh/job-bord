<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManagerApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'status'            => $this->status,
            'match_score'       => $this->match_score,
            'match_breakdown'   => $this->match_breakdown,
            'cover_letter'      => $this->cover_letter,
            'viewed_at'         => $this->viewed_at,
            'ai_fit_score'      => $this->ai_fit_score,
            'ai_strengths'      => $this->ai_strengths ?? [],
            'ai_concerns'       => $this->ai_concerns ?? [],
            'ai_recommendation' => $this->ai_recommendation,
            'ai_summary'        => $this->ai_summary,
            'job'             => new JobResource($this->whenLoaded('job')),
            'candidate'       => $this->whenLoaded('candidate', function () {
                $user = $this->candidate;
                $profile = $user->relationLoaded('candidateProfile') ? $user->candidateProfile : null;
                return [
                    'id'               => $user->id,
                    'name'             => $user->name,
                    'email'            => $user->email,
                    'title'            => $profile?->title,
                    'bio'              => $profile?->bio,
                    'skills'           => $profile?->skills ?? [],
                    'location'         => $profile?->location,
                    'experience_level' => $profile?->experience_level,
                    'expected_salary'  => $profile?->expected_salary,
                    'linkedin_url'     => $profile?->linkedin_url,
                    'github_url'       => $profile?->github_url,
                    'portfolio_url'    => $profile?->portfolio_url,
                    'resume_url'       => $profile?->resume_path ? asset('storage/' . $profile->resume_path) : null,
                    'ai_skills'            => $profile?->ai_skills ?? [],
                    'ai_experience_years'  => $profile?->ai_experience_years,
                    'ai_education'         => $profile?->ai_education ?? [],
                    'ai_parsed_at'         => $profile?->ai_parsed_at,
                ];
            }),
            // Answers with the question text and correct answer for scoring review
            'answers'         => $this->whenLoaded('answers', function () {
                return $this->answers->map(function ($answer) {
                    return [
                        'id'             => $answer->id,
                        'answer'         => $answer->answer,
                        'question'       => $answer->relationLoaded('question') ? [
                            'id'             => $answer->question->id,
                            'question'       => $answer->question->question,
                            'type'           => $answer->question->type,
                            'options'        => $answer->question->options,
                            'weight'         => $answer->question->weight,
                            'correct_answer' => $answer->question->correct_answer,
                        ] : null,
                        'is_correct'     => $answer->relationLoaded('question')
                            && $answer->question->correct_answer !== null
                            && $answer->answer === $answer->question->correct_answer,
                        'ai_score'       => $answer->ai_score,
                        'ai_feedback'    => $answer->ai_feedback,
                    ];
                });
            }),
            'interview_room'  => $this->whenLoaded('interviewRoom', function () {
                $room = $this->interviewRoom;
                return $room ? [
                    'id'           => $room->id,
                    'status'       => $room->status,
                    'type'         => $room->type,
                    'channel_name' => $room->channel_name,
                    'scheduled_at' => $room->scheduled_at,
                    'ai_suggested_questions' => $room->ai_suggested_questions ?? [],
                ] : null;
            }),
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}
