<?php

namespace App\Services;

use App\Models\Discount;
use App\Models\DiscountUsage;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class DiscountLifecycleService
{
    public const STATUS_RESERVED = DiscountUsage::STATUS_RESERVED;
    public const STATUS_CONSUMED = DiscountUsage::STATUS_CONSUMED;
    public const STATUS_RELEASED = DiscountUsage::STATUS_RELEASED;

    public const DEFAULT_TTL_MINUTES = 15;

    /**
     * Atomically reserve a discount slot for an order before any payment
     * reaches a gateway. Locks the discount row, frees stale reservations,
     * re-validates the discount and computes capacity from
     * used_count + active reservations.
     *
     * Returns null when the discount cannot be reserved (exhausted capacity,
     * per-user limit, inactive/expired, or the order has no discount).
     */
    public function reserveForOrder(Order $order, ?int $ttlMinutes = null): ?DiscountUsage
    {
        if (!$order->discount_code_id) {
            return null;
        }

        // Prefer Payment's expires_at; fall back to config; finally default TTL
        $payment = $order->payments()->latest()->first();
        $expiresAt = null;
        if ($payment && $payment->expires_at) {
            $expiresAt = $payment->expires_at;
        } elseif ($ttlMinutes !== null) {
            $expiresAt = now()->addMinutes(max(1, (int) $ttlMinutes));
        } else {
            $configuredTtl = Config::get('payments.reservation_ttl_minutes', self::DEFAULT_TTL_MINUTES);
            $expiresAt = now()->addMinutes(max(1, (int) $configuredTtl));
        }

        return DB::transaction(function () use ($order, $expiresAt) {
            $existing = DiscountUsage::where('order_id', $order->id)->first();

            if ($existing && $existing->status === self::STATUS_CONSUMED) {
                return $existing;
            }

            if ($existing && $existing->status === self::STATUS_RESERVED
                && $existing->expires_at !== null
                && $existing->expires_at->isFuture()) {
                // Extend existing reservation if new expiry is later
                if ($expiresAt->gt($existing->expires_at)) {
                    $existing->update(['expires_at' => $expiresAt]);
                }
                return $existing;
            }

            $discount = Discount::query()
                ->where('id', $order->discount_code_id)
                ->lockForUpdate()
                ->first();

            if (!$discount || !$discount->is_active) {
                return null;
            }

            $this->releaseExpired();

            if (!$this->capacityAvailable($discount, $order->user_id)) {
                return null;
            }

            $now = now();

            if ($existing) {
                $existing->update([
                    'status' => self::STATUS_RESERVED,
                    'reserved_at' => $now,
                    'consumed_at' => null,
                    'released_at' => null,
                    'expires_at' => $expiresAt,
                ]);

                return $existing->fresh();
            }

            return DiscountUsage::create([
                'discount_id' => $discount->id,
                'user_id' => $order->user_id,
                'order_id' => $order->id,
                'discount_amount' => $order->discount_amount ?? 0,
                'status' => self::STATUS_RESERVED,
                'reserved_at' => $now,
                'expires_at' => $expiresAt,
            ]);
        });
    }

    /**
     * Convert an active reservation for the order into a consumed usage and
     * increment used_count exactly once. Idempotent for repeated callbacks.
     *
     * When no reservation exists yet (food orders placed immediately, or
     * legacy orders completed without a prior reserve step) a reservation is
     * created and consumed atomically under the same lock.
     *
     * Returns false when the discount can no longer be used.
     */
    public function consume(Order $order): bool
    {
        if (!$order->discount_code_id) {
            return false;
        }

        return DB::transaction(function () use ($order) {
            $existing = DiscountUsage::where('order_id', $order->id)->first();

            if ($existing && $existing->status === self::STATUS_CONSUMED) {
                return true;
            }

            if ($existing && $existing->status === self::STATUS_RELEASED) {
                return false;
            }

            if (!$existing || $existing->status !== self::STATUS_RESERVED) {
                $reserved = $this->reserveForOrder($order);

                if (!$reserved) {
                    return false;
                }

                $existing = DiscountUsage::where('order_id', $order->id)->first();
            }

            $discount = Discount::query()
                ->where('id', $order->discount_code_id)
                ->lockForUpdate()
                ->first();

            if (!$discount || !$discount->is_active) {
                return false;
            }

            $existing->update([
                'status' => self::STATUS_CONSUMED,
                'consumed_at' => now(),
                'released_at' => null,
                'expires_at' => null,
            ]);

            $discount->increment('used_count');

            return true;
        });
    }

    /**
     * Free an active reservation (failed, cancelled or abandoned payment).
     * Released reservations no longer hold capacity and never increment
     * used_count.
     */
    public function release(Order $order): void
    {
        DB::transaction(function () use ($order) {
            DiscountUsage::where('order_id', $order->id)
                ->where('status', self::STATUS_RESERVED)
                ->update([
                    'status' => self::STATUS_RELEASED,
                    'released_at' => now(),
                    'expires_at' => null,
                ]);
        });
    }

    /**
     * Release reservations whose associated Payment is definitively expired
     * or has no active payment attempt. Returns the number of rows released.
     */
    public function releaseExpired(): int
    {
        return DB::transaction(function () {
            $released = 0;

            $expiredReservations = DiscountUsage::where('status', self::STATUS_RESERVED)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now())
                ->get();

            foreach ($expiredReservations as $reservation) {
                $order = $reservation->order;
                if (!$order) {
                    // Orphaned reservation - safe to release
                    $reservation->update([
                        'status' => self::STATUS_RELEASED,
                        'released_at' => now(),
                        'expires_at' => null,
                    ]);
                    $released++;
                    continue;
                }

                $payment = $order->payments()->latest()->first();
                if (!$payment) {
                    // No payment attempt - safe to release
                    $reservation->update([
                        'status' => self::STATUS_RELEASED,
                        'released_at' => now(),
                        'expires_at' => null,
                    ]);
                    $released++;
                    continue;
                }

                // Only release if payment is NOT in a legitimately pending state
                // with a future expires_at (or no expires_at means open-ended)
                $paymentPending = in_array($payment->status, ['pending']);
                $paymentHasFutureExpiry = $payment->expires_at !== null && $payment->expires_at->isFuture();

                if (!$paymentPending || ($paymentHasFutureExpiry === false && $payment->expires_at !== null)) {
                    // Payment is terminal or definitively expired
                    $reservation->update([
                        'status' => self::STATUS_RELEASED,
                        'released_at' => now(),
                        'expires_at' => null,
                    ]);
                    $released++;
                }
                // Else: payment is pending with valid future expires_at - DO NOT RELEASE
            }

            return $released;
        });
    }

    /**
     * Remaining global capacity for the discount:
     * max_uses - consumed (used_count) - active reservations.
     */
    public function remainingSlots(Discount $discount): int
    {
        if ($discount->max_uses === null) {
            return PHP_INT_MAX;
        }

        $used = (int) $discount->used_count;
        $reserved = $discount->activeReservedCount();

        return max(0, (int) $discount->max_uses - $used - $reserved);
    }

    public function capacityAvailable(Discount $discount, ?int $userId = null): bool
    {
        if ($discount->max_uses !== null && $this->remainingSlots($discount) <= 0) {
            return false;
        }

        if ($userId !== null && $discount->per_user_limit !== null
            && $discount->perUserLimitExceeded($userId)) {
            return false;
        }

        return true;
    }
}
