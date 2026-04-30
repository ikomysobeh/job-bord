<?php

namespace App\Http\Requests\Manager;

use Illuminate\Foundation\Http\FormRequest;

class StoreAutoRejectRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question_id' => ['required', 'exists:screening_questions,id'],
            'condition' => ['required', 'in:equals,not_equals,less_than,greater_than'],
            'value' => ['required', 'string'],
        ];
    }
}
