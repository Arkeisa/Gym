<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ThemeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'primary_color' => $this->primary_color,
            'secondary_color' => $this->secondary_color,
            'accent_color' => $this->accent_color,
            'background_color' => $this->background_color,
            'text_color' => $this->text_color,
            'font_family' => $this->font_family,
            'logo_url' => $this->logo_url,
            'favicon_url' => $this->favicon_url,
            'hero_image_url' => $this->hero_image_url,
            'is_active' => $this->is_active,
        ];
    }
}
