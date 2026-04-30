<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\Log;

class AiFitScoreService
{
    public function __construct(private GitHubAiService $gemini) {}

    /**
     * Score a candidate application against the job.
     * Returns ['fit_score', 'strengths', 'concerns', 'recommendation', 'ai_summary'] or null.
     */
    public function score(Application $application): ?array
    {
        $job       = $application->job;
        $candidate = $application->candidate;
        $profile   = $candidate?->candidateProfile;

        if (!$job || !$candidate) {
            return null;
        }

        // Build profile summary
        $skills         = collect($profile?->ai_skills ?? $profile?->skills ?? [])->join(', ') ?: 'Not specified';
        $experienceYears = $profile?->ai_experience_years ?? 'Unknown';
        $bio            = $profile?->bio ?? 'Not provided';
        $coverLetter    = $application->cover_letter ?? 'Not provided';

        // Build answers summary (include AI feedback for open text)
        $answersSummary = '';
        foreach ($application->answers as $ans) {
            $q = $ans->screeningQuestion;
            if (!$q) continue;
            $line = "- Q: {$q->question}\n  A: {$ans->answer}";
            if ($ans->ai_feedback) {
                $line .= "\n  AI evaluation: {$ans->ai_feedback} (score: {$ans->ai_score}/10)";
            }
            $answersSummary .= $line . "\n";
        }

        if (!$answersSummary) {
            $answersSummary = 'No screening answers provided.';
        }

        $prompt = <<<PROMPT
You are a senior hiring expert. Assess how well this candidate fits the role.

Job Title: {$job->title}
Job Description: {$job->description}

Candidate Profile:
- Skills: {$skills}
- Years of Experience: {$experienceYears}
- Bio: {$bio}
- Cover Letter: {$coverLetter}

Screening Question Responses:
{$answersSummary}

Return ONLY valid JSON with no markdown fences:
{
  "fit_score": <integer 0-100>,
  "strengths": ["...", "...", "..."],
  "concerns": ["...", "..."],
  "recommendation": "<one of: strong_hire | hire | maybe | reject>",
  "ai_summary": "<2-3 paragraph narrative assessment of this candidate>"
}

Scoring guide:
- 85-100: Exceptional fit (strong_hire)
- 70-84: Good fit (hire)
- 50-69: Possible fit (maybe)
- 0-49: Poor fit (reject)
PROMPT;

        $result = $this->gemini->generateJson($prompt);

        if (!$result || !isset($result['fit_score'])) {
            Log::warning('AiFitScore: unexpected response', ['application_id' => $application->id]);
            return null;
        }

        return [
            'fit_score'      => max(0, min(100, (int) $result['fit_score'])),
            'strengths'      => (array) ($result['strengths'] ?? []),
            'concerns'       => (array) ($result['concerns'] ?? []),
            'recommendation' => in_array($result['recommendation'] ?? '', ['strong_hire', 'hire', 'maybe', 'reject'])
                                    ? $result['recommendation']
                                    : 'maybe',
            'ai_summary'     => (string) ($result['ai_summary'] ?? ''),
        ];
    }
}
