<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManagerScreeningQuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'question'       => $this->question,
            'type'           => $this->type,
            'options'        => $this->options,
            'weight'         => $this->weight,
            'correct_answer' => $this->correct_answer,
            'created_at'     => $this->created_at,
        ];
    }
}
