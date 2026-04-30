<?php

namespace App\Services;

use App\Jobs\ParseResumeWithAI;
use App\Models\CandidateProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CandidateProfileService
{
    public function getProfile(User $user): array
    {
        $profile = CandidateProfile::where('user_id', $user->id)->first();

        if (!$profile) {
            return [];
        }

        return [
            'title'            => $profile->title,
            'bio'              => $profile->bio,
            'location'         => $profile->location,
            'experience_level' => $profile->experience_level,
            'skills'           => $profile->skills ?? [],
            'expected_salary'  => $profile->expected_salary,
            'linkedin_url'     => $profile->linkedin_url,
            'github_url'       => $profile->github_url,
            'portfolio_url'    => $profile->portfolio_url,
            'resume_url'       => $profile->resume_path ? asset('storage/' . $profile->resume_path) : null,
        ];
    }

    public function updateProfile(User $user, array $data): CandidateProfile
    {
        return CandidateProfile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );
    }

    public function uploadResume(User $user, UploadedFile $file): CandidateProfile
    {
        $profile = CandidateProfile::firstOrCreate(['user_id' => $user->id]);

        if ($profile->resume_path && Storage::disk('public')->exists($profile->resume_path)) {
            Storage::disk('public')->delete($profile->resume_path);
        }

        $path = $file->store("resumes/{$user->id}", 'public');

        $profile->update(['resume_path' => $path]);

        $fresh = $profile->fresh();

        ParseResumeWithAI::dispatch($fresh)->afterResponse();

        return $fresh;
    }
}
