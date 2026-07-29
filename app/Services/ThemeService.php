<?php
namespace App\Services;

use App\Models\Theme;
use Illuminate\Support\Facades\Cache;

class ThemeService
{
    public function getCssVariables(int $tenantId = null): array
    {
        $cacheKey = "theme_css_vars_{$tenantId}";
        return Cache::tags(['themes'])->remember($cacheKey, 3600, function () use ($tenantId) {
            $theme = Theme::where('tenant_id', $tenantId)->first();
            return $theme ? $theme->toCssVariables() : $this->getDefaultVariables();
        });
    }

    public function getDefaultVariables(): array
    {
        return [
            '--color-primary' => '#f59e0b',
            '--color-secondary' => '#1f2937',
            '--color-accent' => '#f97316',
            '--color-background' => '#ffffff',
            '--color-surface' => '#f9fafb',
            '--color-text' => '#111827',
            '--color-muted' => '#6b7280',
            '--radius-card' => '0.75rem',
            '--radius-button' => '0.5rem',
        ];
    }

    public function clearCache(?int $tenantId = null): void
    {
        Cache::tags(['themes'])->flush();
    }
}