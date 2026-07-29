<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray($request)
    {
        $price = $this->price;
        $quantity = $this->quantity;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'quantity' => $quantity,
            'price' => $price,
            'original_price' => $this->original_price,
            'discount_percentage' => $this->discount_percentage,
            'image' => $this->image,
            'line_total' => $price * $quantity,
        ];
    }
}
