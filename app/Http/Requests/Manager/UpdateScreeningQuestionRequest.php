<?php

namespace App\Http\Requests\Manager;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScreeningQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => ['sometimes', 'required', 'string', 'max:500'],
            'type' => ['sometimes', 'required', 'in:multiple_choice,yes_no,open_text'],
            'options' => ['nullable', 'array', 'min:2'],
            'options.*' => ['string', 'max:100'],
            'correct_answer' => ['nullable', 'string'],
            'weight' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
