<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserAchievementResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'achievement' => new AchievementResource($this->whenLoaded('achievement')),
            'progress_percentage' => $this->progress_percentage,
            'earned_at' => $this->earned_at?->toISOString(),
            'tasks_progress' => $this->tasks_progress,
        ];
    }
}
