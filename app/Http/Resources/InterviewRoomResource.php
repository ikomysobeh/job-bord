<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InterviewRoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'channel'     => $this->channel,
            'type'        => $this->type,
            'status'      => $this->status,
            'scheduled_at'=> $this->scheduled_at,
            'started_at'  => $this->started_at,
            'ended_at'    => $this->ended_at,
            'application' => new ApplicationResource($this->whenLoaded('application')),
            'created_at'  => $this->created_at,
        ];
    }
}
