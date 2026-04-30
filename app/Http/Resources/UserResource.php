<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'email'        => $this->email,
            'account_type' => $this->account_type,
            'company_id'   => $this->company_id,
            'roles'        => $this->whenLoaded('roles', fn () => $this->getRoleNames()),
            'company'      => new CompanyResource($this->whenLoaded('company')),
            'created_at'   => $this->created_at,
        ];
    }
}
