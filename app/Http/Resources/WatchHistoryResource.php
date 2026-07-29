<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WatchHistoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'video' => new VideoResource($this->whenLoaded('video')),
            'position_seconds' => $this->position_seconds,
            'duration_seconds' => $this->duration_seconds,
            'percentage_completed' => $this->percentage_completed,
            'is_completed' => $this->is_completed,
            'last_watched_at' => $this->last_watched_at?->toISOString(),
            'resume_position' => $this->resume_position,
        ];
    }
}
