<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class ApplyJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_id'  => ['required', 'integer', 'exists:job_listings,id'],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'answers' => ['nullable', 'array'],
            'answers.*.question_id' => ['required_with:answers', 'exists:screening_questions,id'],
            'answers.*.answer' => ['required_with:answers', 'string'],
            'resume' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }
}
