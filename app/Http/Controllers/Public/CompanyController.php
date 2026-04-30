<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function jobs(Company $company): JsonResponse
    {
        $company->load([
            'jobs' => fn($q) => $q->where('status', 'published')
                ->where(function ($q) {
                    $q->whereNull('deadline')->orWhere('deadline', '>=', now());
                })
                ->latest('published_at'),
        ]);

        return response()->json($company);
    }
}
