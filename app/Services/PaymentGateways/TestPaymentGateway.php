<?php

namespace App\Services\PaymentGateways;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestPaymentGateway implements PaymentGatewayInterface
{
    public function initiate(Payment $payment): array
    {
        $reference = 'TEST-' . (string) Str::uuid();

        return [
            'success' => true,
            'redirect_url' => route('member.payment.test.show', ['order' => $payment->order_id]),
            'transaction_id' => $reference,
            'reference_id' => $reference,
        ];
    }

    public function verify(Request $request): array
    {
        return [
            'success' => true,
            'transaction_id' => $request->get('transaction_id'),
            'reference_id' => $request->get('reference_id', 'TEST-' . Str::uuid()),
            'message' => 'پرداخت آزمایشی با موفقیت انجام شد.',
        ];
    }

    public function isDriver(string $driver): bool
    {
        return $driver === 'test';
    }
}
