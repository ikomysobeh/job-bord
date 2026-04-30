<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'website'     => $this->website,
            'logo_url'    => $this->logo_path ? asset('storage/'.$this->logo_path) : null,
            'status'      => $this->status,
            'created_at'  => $this->created_at,
        ];
    }
}
