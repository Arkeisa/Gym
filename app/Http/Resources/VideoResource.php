<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VideoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'thumbnail_url' => $this->thumbnail_url,
            'video_url' => $this->video_url,
            'hls_url' => $this->hls_url,
            'duration_seconds' => $this->duration_seconds,
            'duration_formatted' => $this->duration_formatted,
            'difficulty' => $this->difficulty,
            'is_free_preview' => $this->is_free_preview,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'is_published' => $this->is_published,
            'processing_status' => $this->processing_status,
            'views_count' => $this->views_count,
            'likes_count' => $this->likes_count,
            'created_at' => $this->created_at?->toISOString(),
            'categories' => VideoCategoryResource::collection($this->whenLoaded('categories')),
            'packages' => PackageResource::collection($this->whenLoaded('packages')),
            'watch_progress' => new WatchHistoryResource($this->whenLoaded('watchProgress')),
        ];
    }
}
