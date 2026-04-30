<?php

namespace App\Services;

use App\Models\ScreeningQuestion;

class MatchScoreService
{
    public function calculate(array $answers, \App\Models\Job $job): array
    {
        $questions = $job->screeningQuestions()
            ->whereIn('type', ['multiple_choice', 'yes_no'])
            ->get()
            ->keyBy('id');

        if ($questions->isEmpty()) {
            return ['score' => 0, 'breakdown' => ['strong' => [], 'weak' => []]];
        }

        $totalWeight = $questions->sum('weight');
        $earnedWeight = 0;
        $strong = [];
        $weak = [];

        $answersMap = collect($answers)->keyBy('question_id');

        foreach ($questions as $question) {
            $answer = $answersMap->get($question->id);
            $candidateAnswer = $answer ? strtolower(trim($answer['answer'])) : null;
            $correctAnswer = strtolower(trim($question->correct_answer ?? ''));

            if ($candidateAnswer === $correctAnswer) {
                $earnedWeight += $question->weight;
                $strong[] = $question->question;
            } else {
                $weak[] = $question->question;
            }
        }

        $score = $totalWeight > 0 ? (int) round(($earnedWeight / $totalWeight) * 100) : 0;

        return [
            'score' => $score,
            'breakdown' => [
                'strong' => $strong,
                'weak' => $weak,
            ],
        ];
    }
}
