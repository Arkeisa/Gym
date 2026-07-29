<?php

namespace App\Services;

use App\Models\Package;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'gym_cart';

    public function getItems(): array
    {
        return Session::get($this->sessionKey, []);
    }

    public function addItem(Package $package): array
    {
        $items = $this->getItems();

        if (isset($items[$package->id])) {
            return $items;
        }

        $items[$package->id] = [
            'package_id' => $package->id,
            'name' => $package->name,
            'slug' => $package->slug,
            'price' => (float) $package->price,
            'duration_days' => $package->duration_days,
            'short_description' => $package->short_description,
            'thumbnail_path' => $package->thumbnail_path,
            'benefits' => $package->benefits ?? [],
            'added_at' => now()->toISOString(),
        ];

        Session::put($this->sessionKey, $items);

        return $items;
    }

    public function removeItem(int $packageId): array
    {
        $items = $this->getItems();
        unset($items[$packageId]);
        Session::put($this->sessionKey, $items);

        return $items;
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
    }

    public function getCount(): int
    {
        return count($this->getItems());
    }

    public function getSubtotal(): float
    {
        return array_sum(array_column($this->getItems(), 'price'));
    }

    public function hasItem(int $packageId): bool
    {
        return isset($this->getItems()[$packageId]);
    }

    public function getPackageIds(): array
    {
        return array_keys($this->getItems());
    }

    public function getItemsWithModels(): array
    {
        $items = $this->getItems();
        if (empty($items)) {
            return [];
        }

        $packages = Package::whereIn('id', array_keys($items))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $validItems = [];
        foreach ($items as $id => $item) {
            if (isset($packages[$id])) {
                $validItems[$id] = array_merge($item, [
                    'package' => $packages[$id],
                ]);
            }
        }

        if (count($validItems) !== count($items)) {
            Session::put($this->sessionKey, collect($validItems)->only(array_keys($items))->toArray());
        }

        return $validItems;
    }
}
