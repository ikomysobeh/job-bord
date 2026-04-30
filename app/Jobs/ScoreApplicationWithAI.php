<?php

namespace App\Jobs;

use App\Models\Application;
use App\Services\AiAnswerEvaluatorService;
use App\Services\AiFitScoreService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ScoreApplicationWithAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Application $application) {}

    public function handle(
        AiAnswerEvaluatorService $evaluator,
        AiFitScoreService        $fitScorer
    ): void {
        try {
            // Reload with relationships
            $application = $this->application->load(['answers.screeningQuestion', 'job', 'candidate.candidateProfile']);

            // 1. Evaluate each open_text answer
            foreach ($application->answers as $answer) {
                if ($answer->screeningQuestion?->type !== 'open_text') {
                    continue;
                }

                $evaluation = $evaluator->evaluate($answer);
                if ($evaluation) {
                    $answer->update([
                        'ai_score'    => $evaluation['score'],
                        'ai_feedback' => $evaluation['feedback'],
                    ]);
                }
            }

            // Reload answers so fit scorer can read updated ai_feedback
            $application->load('answers.screeningQuestion');

            // 2. Score overall fit
            $fit = $fitScorer->score($application);
            if ($fit) {
                $application->update([
                    'ai_fit_score'      => $fit['fit_score'],
                    'ai_strengths'      => $fit['strengths'],
                    'ai_concerns'       => $fit['concerns'],
                    'ai_recommendation' => $fit['recommendation'],
                    'ai_summary'        => $fit['ai_summary'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('ScoreApplicationWithAI failed', [
                'application_id' => $this->application->id,
                'error'          => $e->getMessage(),
            ]);
        }
    }
}
