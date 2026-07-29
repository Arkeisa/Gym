<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'package' => new PackageResource($this->whenLoaded('package')),
            'starts_at' => $this->starts_at?->toISOString(),
            'ends_at' => $this->ends_at?->toISOString(),
            'days_remaining' => $this->days_remaining,
            'is_active' => $this->is_active,
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
        ];
    }
}
