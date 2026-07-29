<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'details' => $this->details,
            'price' => $this->price,
            'category' => $this->category,
            'image' => asset($this->image),
            'created_at' => $this->created_at,
        ];
    }
}
