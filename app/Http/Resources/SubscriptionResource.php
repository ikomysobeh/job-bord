<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'status'         => $this->status,
            'billing_cycle'  => $this->billing_cycle,
            'current_period_start' => $this->current_period_start,
            'current_period_end'   => $this->current_period_end,
            'plan'           => new SubscriptionPlanResource($this->whenLoaded('plan')),
            'created_at'     => $this->created_at,
        ];
    }
}
