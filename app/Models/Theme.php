<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'is_active',
        'primary_color',
        'secondary_color',
        'accent_color',
        'background_color',
        'surface_color',
        'text_color',
        'text_secondary_color',
        'border_color',
        'error_color',
        'success_color',
        'warning_color',
        'info_color',
        'primary_font',
        'secondary_font',
        'heading_font',
        'border_radius',
        'button_radius',
        'card_radius',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function toCssVariables(): array
    {
        return [
            '--primary-color' => $this->primary_color,
            '--secondary-color' => $this->secondary_color,
            '--accent-color' => $this->accent_color,
            '--background-color' => $this->background_color,
            '--surface-color' => $this->surface_color,
            '--text-color' => $this->text_color,
            '--text-secondary-color' => $this->text_secondary_color,
            '--border-color' => $this->border_color,
            '--error-color' => $this->error_color,
            '--success-color' => $this->success_color,
            '--warning-color' => $this->warning_color,
            '--info-color' => $this->info_color,
            '--primary-font' => $this->primary_font,
            '--secondary-font' => $this->secondary_font,
            '--heading-font' => $this->heading_font,
            '--border-radius' => $this->border_radius . 'px',
            '--button-radius' => $this->button_radius . 'px',
            '--card-radius' => $this->card_radius . 'px',
        ];
    }
}
