<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\UpdateCompanyRequest;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $companyService) {}

    public function update(UpdateCompanyRequest $request): JsonResponse
    {
        $company = $this->companyService->update(
            app('tenant'),
            $request->validated(),
            $request->file('logo'),
        );

        return response()->json([
            'message' => 'Company profile updated.',
            'company' => $company,
        ]);
    }
}
