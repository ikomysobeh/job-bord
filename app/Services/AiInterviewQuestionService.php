<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\Log;

class AiInterviewQuestionService
{
    public function __construct(private GitHubAiService $gemini) {}

    /**
     * Generate tailored interview questions for a candidate.
     * Returns an array of question strings, or null on failure.
     */
    public function generate(Application $application): ?array
    {
        $job     = $application->job;
        $candidate = $application->candidate;
        $profile = $candidate?->candidateProfile;

        if (!$job) {
            return null;
        }

        $skills         = collect($profile?->ai_skills ?? $profile?->skills ?? [])->join(', ') ?: 'Not specified';
        $experienceYears = $profile?->ai_experience_years ?? 'Unknown';
        $bio            = $profile?->bio ?? 'Not provided';

        // Gather concerns from AI fit score as weak areas to probe
        $concerns = collect($application->ai_concerns ?? [])
            ->map(fn($c) => "- {$c}")
            ->join("\n") ?: 'None identified.';

        $prompt = <<<PROMPT
You are an experienced technical interviewer. Generate 8 tailored interview questions for this candidate.

Job Title: {$job->title}
Job Description: {$job->description}

Candidate:
- Skills: {$skills}
- Years of Experience: {$experienceYears}
- Bio: {$bio}

Identified concerns to probe:
{$concerns}

Return ONLY valid JSON with no markdown fences — an array of exactly 8 question strings:
["Question 1?", "Question 2?", ..., "Question 8?"]

Guidelines:
- Mix behavioral, situational, and technical questions
- Include at least 2 questions targeting the identified concerns
- Keep questions open-ended and specific to this role
PROMPT;

        $result = $this->gemini->generateJson($prompt);

        if (!is_array($result) || count($result) === 0) {
            // Gemini might return an object — handle both
            if (is_array($result) && isset($result['questions'])) {
                $result = $result['questions'];
            } else {
                Log::warning('AiInterviewQuestions: unexpected response', ['application_id' => $application->id]);
                return null;
            }
        }

        return array_values(array_filter($result, 'is_string'));
    }
}
