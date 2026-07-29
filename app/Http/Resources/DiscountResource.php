<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DiscountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'description' => $this->description,
            'percentage' => $this->percentage,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
            'min_order_amount' => $this->min_order_amount,
            'max_uses' => $this->max_uses,
            'used_count' => $this->used_count,
            'is_valid' => $this->is_valid,
            'status_label' => $this->status_label,
            'status_color' => $this->status_color,
            'created_at' => $this->created_at,
        ];
    }
}
