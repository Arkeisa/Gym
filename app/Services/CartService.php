<?php

namespace App\Services;

use App\Models\Discount;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'gym_cart';

    protected string $discountSessionKey = 'gym_cart_discount';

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
        $this->removeDiscount();
    }

    public function applyDiscount(Discount $discount): void
    {
        Session::put($this->discountSessionKey, [
            'discount_id' => $discount->id,
            'code' => $discount->code,
            'applied_at' => now()->toIso8601String(),
        ]);
    }

    public function getAppliedDiscount(): ?Discount
    {
        $data = Session::get($this->discountSessionKey);

        if (empty($data['discount_id'])) {
            return null;
        }

        return Discount::find($data['discount_id']);
    }

    public function hasAppliedDiscount(): bool
    {
        return $this->getAppliedDiscount() !== null;
    }

    public function removeDiscount(): void
    {
        Session::forget($this->discountSessionKey);
    }

    public function getDiscountedTotals(): array
    {
        $subtotal = $this->getSubtotal();
        $discount = $this->getAppliedDiscount();

        $discountAmount = 0;
        $percentage = null;
        $code = null;

        $userId = Auth::id();

        if ($discount && $discount->isValid()
            && ($userId === null || !$discount->perUserLimitExceeded($userId))
            && ($discount->min_order_amount === null || $subtotal >= (float) $discount->min_order_amount)) {
            $percentage = (float) $discount->percentage;
            $discountAmount = round($subtotal * ($percentage / 100), 2);
            $code = $discount->code;
        }

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'discount_percentage' => $percentage,
            'discount_code' => $code,
            'final_total' => max(0, $subtotal - $discountAmount),
        ];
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
