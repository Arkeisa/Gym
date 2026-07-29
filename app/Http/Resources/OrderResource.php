<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'subtotal' => $this->subtotal,
            'discount_amount' => $this->discount_amount,
            'delivery_cost' => $this->delivery_cost,
            'final_total' => $this->final_total,
            'discount_code' => $this->discount_code,
            'is_terminal' => $this->is_terminal,
            'can_delete' => $this->can_delete,
            'allowed_transitions' => $this->allowed_transitions,
            'items_count' => $this->whenCounted('items'),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at,
        ];
    }
}
