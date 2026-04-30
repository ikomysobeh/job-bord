<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'slug'           => $this->slug,
            'price_monthly'  => $this->price_monthly,
            'price_yearly'   => $this->price_yearly,
            'features'       => $this->features,
            'created_at'     => $this->created_at,
        ];
    }
}
