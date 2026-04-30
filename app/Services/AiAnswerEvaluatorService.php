<?php

namespace App\Services;

use App\Models\ApplicationAnswer;
use App\Models\ScreeningQuestion;
use Illuminate\Support\Facades\Log;

class AiAnswerEvaluatorService
{
    public function __construct(private GitHubAiService $gemini) {}

    /**
     * Evaluate an open_text answer against the question's ideal_answer criteria.
     * Returns ['score' => 0-10, 'feedback' => '...'] or null on failure.
     */
    public function evaluate(ApplicationAnswer $answer): ?array
    {
        /** @var ScreeningQuestion|null $question */
        $question = $answer->screeningQuestion;

        if (!$question || $question->type !== 'open_text') {
            return null;
        }

        $criteria = $question->ideal_answer ?? 'No specific criteria provided — use general quality judgment.';

        $prompt = <<<PROMPT
You are an expert talent assessor evaluating a candidate's written answer to a job screening question.

Question: {$question->question}

Ideal answer criteria: {$criteria}

Candidate's answer: {$answer->answer}

Evaluate the answer and return ONLY valid JSON with no markdown fences:
{
  "score": <integer 0-10>,
  "feedback": "<one or two sentence constructive assessment>"
}

Scoring guide:
- 9-10: Excellent, clearly meets or exceeds criteria
- 7-8: Good, mostly meets criteria with minor gaps
- 5-6: Adequate, partially meets criteria
- 3-4: Weak, significant gaps
- 0-2: Poor or irrelevant
PROMPT;

        $result = $this->gemini->generateJson($prompt);

        if (!$result || !isset($result['score'], $result['feedback'])) {
            Log::warning('AiAnswerEvaluator: unexpected response', ['answer_id' => $answer->id]);
            return null;
        }

        return [
            'score'    => max(0, min(10, (int) $result['score'])),
            'feedback' => (string) $result['feedback'],
        ];
    }
}
