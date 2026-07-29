<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray($request)
    {
        $livePrice = $this->live_price;
        $quantity = $this->quantity;

        return [
            'id' => $this->id,
            'userid' => $this->userid,
            'food_id' => $this->food_id,
            'title' => $this->title,
            'details' => $this->details,
            'price' => $livePrice,
            'original_price' => (float) $this->price,
            'image' => asset($this->image),
            'quantity' => $quantity,
            'subtotal' => $this->subtotal,
            'in_stock' => $this->food !== null,
        ];
    }
}
