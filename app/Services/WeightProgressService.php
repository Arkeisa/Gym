<?php

namespace App\Services;

use App\Models\User;
use App\Models\WeightEntry;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class WeightProgressService
{
    public function logWeight(User $user, float $weightKg, ?Carbon $recordedAt = null, ?string $note = null): WeightEntry
    {
        return WeightEntry::create([
            'user_id' => $user->id,
            'weight_kg' => round($weightKg, 1),
            'recorded_at' => $recordedAt ?: now(),
            'note' => $note ?: null,
        ]);
    }

    public function getHistory(User $user, int $limit = 60): Collection
    {
        return WeightEntry::forUser($user->id)
            ->latestFirst()
            ->limit(max(1, $limit))
            ->get();
    }

    public function getSeries(User $user, int $limit = 60): Collection
    {
        return WeightEntry::forUser($user->id)
            ->chronological()
            ->limit(max(1, $limit))
            ->get();
    }

    public function getLatest(User $user): ?WeightEntry
    {
        return WeightEntry::forUser($user->id)
            ->latestFirst()
            ->first();
    }

    public function getRange(Collection $series): array
    {
        $weights = $series->pluck('weight_kg')->map(fn ($w) => (float) $w);

        if ($weights->isEmpty()) {
            return ['min' => 0, 'max' => 0, 'span' => 1];
        }

        $min = $weights->min();
        $max = $weights->max();
        $span = $max - $min;

        if ($span <= 0) {
            $span = max(2, $max * 0.05);
            $min -= $span / 2;
            $max += $span / 2;
        } else {
            $pad = $span * 0.15;
            $min -= $pad;
            $max += $pad;
        }

        return [
            'min' => round($min, 1),
            'max' => round($max, 1),
            'span' => max(1, round($max - $min, 1)),
        ];
    }

    public function toChartData(Collection $series): array
    {
        $points = [];
        $labels = [];

        foreach ($series as $entry) {
            $points[] = (float) $entry->weight_kg;
            $labels[] = \Morilog\Jalali\Jalalian::fromCarbon($entry->recorded_at)->format('m/d');
        }

        return [
            'weights' => $points,
            'labels' => $labels,
            'range' => $this->getRange($series),
        ];
    }
}
