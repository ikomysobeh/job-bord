<?php

namespace App\Http\Requests\Manager;

use Illuminate\Foundation\Http\FormRequest;

class StoreScreeningQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:500'],
            'type' => ['required', 'in:multiple_choice,yes_no,open_text'],
            'options' => ['required_if:type,multiple_choice', 'nullable', 'array', 'min:2'],
            'options.*' => ['string', 'max:100'],
            'correct_answer' => ['required_if:type,multiple_choice', 'required_if:type,yes_no', 'nullable', 'string'],
            'weight' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
