<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => ['nullable', 'string', 'max:100'],
            'bio'              => ['nullable', 'string', 'max:2000'],
            'location'         => ['nullable', 'string', 'max:100'],
            'experience_level' => ['nullable', 'in:junior,mid,senior'],
            'skills'           => ['nullable', 'array'],
            'skills.*'         => ['string', 'max:50'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'expected_salary'  => ['nullable', 'integer', 'min:0'],
            'linkedin_url'     => ['nullable', 'url', 'max:255'],
            'github_url'       => ['nullable', 'url', 'max:255'],
            'portfolio_url'    => ['nullable', 'url', 'max:255'],
        ];
    }
}
