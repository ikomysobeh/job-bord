<?php

namespace App\Services;

use App\Events\ApplicationSubmitted;
use App\Jobs\ScoreApplicationWithAI;
use App\Models\Application;
use App\Models\ApplicationAnswer;
use App\Models\CandidateProfile;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class ApplicationService
{
    public function __construct(
        private MatchScoreService $matchScoreService,
        private AutoRejectService $autoRejectService,
    ) {}

    public function apply(User $candidate, Job $job, array $data, ?UploadedFile $resumeFile = null): Application
    {
        // Check duplicate
        $existing = Application::withoutGlobalScopes()
            ->where('job_id', $job->id)
            ->where('candidate_id', $candidate->id)
            ->first();

        if ($existing) {
            throw new ConflictHttpException('You have already applied to this job.');
        }

        // Check deadline
        if ($job->deadline && $job->deadline->isPast()) {
            throw new UnprocessableEntityHttpException('The application deadline for this job has passed.');
        }

        return DB::transaction(function () use ($candidate, $job, $data, $resumeFile) {
            $answers = $data['answers'];

            // Calculate match score
            $matchResult = $this->matchScoreService->calculate($answers, $job);

            // Handle resume
            $resumePath = null;
            if ($resumeFile) {
                $resumePath = $resumeFile->store("resumes/applications/{$candidate->id}", 'public');
            } else {
                $profile = CandidateProfile::where('user_id', $candidate->id)->first();
                $resumePath = $profile?->resume_path;
            }

            // Create application
            $application = Application::create([
                'job_id' => $job->id,
                'candidate_id' => $candidate->id,
                'tenant_id' => $job->tenant_id,
                'status' => 'pending',
                'match_score' => $matchResult['score'],
                'match_breakdown' => $matchResult['breakdown'],
                'resume_path' => $resumePath,
                'applied_at' => now(),
            ]);

            // Insert answers
            $answersToInsert = collect($answers)->map(fn($a) => [
                'application_id' => $application->id,
                'question_id' => $a['question_id'],
                'answer' => $a['answer'],
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray();

            ApplicationAnswer::insert($answersToInsert);

            // Re-load answers for auto-reject evaluation
            $application->load('answers');

            // Evaluate auto-reject rules
            if ($this->autoRejectService->evaluate($application, $job)) {
                $application->update(['status' => 'auto_rejected']);
            }

            // Fire event
            event(new ApplicationSubmitted($application));

            ScoreApplicationWithAI::dispatch($application)->afterResponse();

            return $application->fresh(['answers', 'job.company']);
        });
    }

    public function list(User $candidate): \Illuminate\Database\Eloquent\Collection
    {
        return Application::withoutGlobalScopes()
            ->with(['job:id,title,status,tenant_id', 'job.company:id,name,logo_path', 'interviewRoom'])
            ->where('candidate_id', $candidate->id)
            ->orderByDesc('applied_at')
            ->get();
    }

    public function show(User $candidate, Application $application): Application
    {
        if ($application->candidate_id !== $candidate->id) {
            abort(403, 'You do not own this application.');
        }

        return $application->load(['answers.question', 'job.company', 'interviewRoom']);
    }
}
