<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\UpdateCandidateProfileRequest;
use App\Http\Requests\Candidate\UploadResumeRequest;
use App\Services\CandidateProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private CandidateProfileService $profileService) {}

    public function show(Request $request): JsonResponse
    {
        $profile = $this->profileService->getProfile($request->user());
        return response()->json($profile);
    }

    public function update(UpdateCandidateProfileRequest $request): JsonResponse
    {
        $profile = $this->profileService->updateProfile($request->user(), $request->validated());
        return response()->json([
            'message' => 'Profile updated successfully.',
            'profile' => $profile,
        ]);
    }

    public function uploadResume(UploadResumeRequest $request): JsonResponse
    {
        $profile = $this->profileService->uploadResume($request->user(), $request->file('resume'));
        return response()->json([
            'message' => 'Resume uploaded successfully.',
            'resume_url' => asset('storage/' . $profile->resume_path),
        ]);
    }
}
