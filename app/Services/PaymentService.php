<?php
namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function createPayment(Order $order, User $user, array $data = []): Payment
    {
        return Payment::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'provider' => $data['provider'] ?? 'manual',
            'amount' => $order->final_total,
            'currency' => $data['currency'] ?? 'USD',
            'status' => 'pending',
            'request_payload' => $data,
        ]);
    }

    public function markPaid(Payment $payment, array $responseData = []): Payment
    {
        $payment->update([
            'status' => 'paid',
            'response_payload' => $responseData,
            'paid_at' => now(),
        ]);
        $payment->order->update(['status' => 'paid']);
        return $payment->fresh();
    }

    public function markFailed(Payment $payment, string $message = null, string $code = null): Payment
    {
        $payment->update([
            'status' => 'failed',
            'failure_message' => $message,
            'failure_code' => $code,
            'failed_at' => now(),
        ]);
        return $payment->fresh();
    }

    public function processRefund(Payment $payment, float $amount, string $reason = null): Payment
    {
        $payment->update([
            'status' => 'refunded',
            'refunded_amount' => $amount,
            'refunded_at' => now(),
        ]);
        return $payment->fresh();
    }
}