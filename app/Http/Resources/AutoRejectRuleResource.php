<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AutoRejectRuleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'field'      => $this->field,
            'operator'   => $this->operator,
            'value'      => $this->value,
            'created_at' => $this->created_at,
        ];
    }
}
