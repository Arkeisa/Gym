<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'original_price' => $this->original_price,
            'discount_percentage' => $this->discount_percentage,
            'duration_days' => $this->duration_days,
            'duration_label' => $this->duration_label,
            'video_access' => $this->video_access,
            'max_videos' => $this->max_videos,
            'features' => $this->features,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
            'thumbnail_url' => $this->thumbnail_url,
            'sort_order' => $this->sort_order,
            'members_count' => $this->whenCounted('members'),
            'videos_count' => $this->whenCounted('videos'),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
