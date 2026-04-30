<?php

namespace App\Jobs;

use App\Models\CandidateProfile;
use App\Services\AiResumeParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ParseResumeWithAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public CandidateProfile $profile) {}

    public function handle(AiResumeParserService $parser): void
    {
        try {
            $result = $parser->parse($this->profile);

            if (!$result) {
                return;
            }

            $this->profile->update([
                'ai_skills'           => $result['skills']           ?? null,
                'ai_experience_years' => $result['experience_years'] ?? null,
                'ai_education'        => $result['education']        ?? null,
                'ai_parsed_at'        => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('ParseResumeWithAI failed', [
                'profile_id' => $this->profile->id,
                'error'      => $e->getMessage(),
            ]);
        }
    }
}
