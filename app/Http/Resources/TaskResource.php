<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'target' => $this->target,
            'points' => $this->points,
            'is_repeatable' => $this->is_repeatable,
            'requires_evidence' => $this->requires_evidence,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }
}
