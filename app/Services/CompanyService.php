<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class CompanyService
{
    public function update(Company $company, array $data, ?UploadedFile $logo = null): Company
    {
        if ($logo) {
            if ($company->logo_path && Storage::disk('public')->exists($company->logo_path)) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $logo->store("logos/{$company->id}", 'public');
        }

        unset($data['logo']);
        $company->update($data);

        return $company->fresh();
    }
}
