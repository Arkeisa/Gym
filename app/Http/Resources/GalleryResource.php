<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'details' => $this->details,
            'image' => asset($this->image),
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'gradient' => $this->gradient,
            'link' => $this->link,
            'category_slug' => $this->category_slug,
            'created_at' => $this->created_at,
        ];
    }
}
