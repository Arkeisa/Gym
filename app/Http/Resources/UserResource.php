<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'lastname' => $this->lastname,
            'email' => $this->email,
            'status' => $this->status,
            'roles' => $this->roles->pluck('slug'),
            'created_at' => $this->created_at,
        ];
    }
}
