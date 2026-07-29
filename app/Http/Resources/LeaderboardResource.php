<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LeaderboardResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'period' => $this->period,
            'scope' => $this->scope,
            'entries' => $this->entries->map(fn ($entry) => [
                'rank' => $entry['rank'],
                'user_id' => $entry['user_id'],
                'user_name' => $entry['user_name'],
                'points' => $entry['points'],
                'rank_change' => $entry['rank_change'],
                'avatar_url' => $entry['avatar_url'],
            ]),
        ];
    }
}
