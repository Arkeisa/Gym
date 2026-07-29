<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AchievementResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'icon_path' => $this->icon_path,
            'scope' => $this->scope,
            'points' => $this->points,
            'is_active' => $this->is_active,
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'tasks' => TaskResource::collection($this->whenLoaded('tasks')),
            'earned_count' => $this->whenCounted('userAchievements'),
        ];
    }
}
