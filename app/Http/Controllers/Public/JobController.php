<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobDetailResource;
use App\Http\Resources\JobResource;
use App\Models\Company;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'search'           => ['nullable', 'string', 'max:100'],
            'location'         => ['nullable', 'string'],
            'type'             => ['nullable', 'in:full_time,part_time,contract,internship'],
            'experience'       => ['nullable', 'in:junior,mid,senior'],
            'experience_level' => ['nullable', 'in:junior,mid,senior'],
            'work_arrangement' => ['nullable', 'in:remote,hybrid,on-site,on_site'],
            'salary_min'       => ['nullable', 'integer'],
            'salary_max'       => ['nullable', 'integer'],
            'category'         => ['nullable', 'string'],
        ]);

        $query = Job::withoutGlobalScopes()
            ->with('company:id,name,logo_path')
            ->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('deadline')->orWhere('deadline', '>=', now());
            });

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('experience')) {
            $query->where('experience_level', $request->experience);
        }

        if ($request->filled('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        if ($request->filled('work_arrangement')) {
            $val = str_replace('_', '-', $request->work_arrangement);
            $query->where('work_arrangement', $val);
        }

        if ($request->filled('salary_min')) {
            $query->where('salary_max', '>=', $request->salary_min);
        }

        if ($request->filled('salary_max')) {
            $query->where('salary_min', '<=', $request->salary_max);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $jobs = $query->latest('published_at')->paginate(15);

        return JobResource::collection($jobs)->response();
    }

    public function show(Job $job): JsonResponse
    {
        abort_if($job->status !== 'published', 404, 'Job not found.');

        $job->load(['company', 'screeningQuestions']);

        return (new JobDetailResource($job))->response();
    }
}
