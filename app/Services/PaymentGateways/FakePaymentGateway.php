<?php

namespace App\Services\PaymentGateways;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Payment;
use Illuminate\Http\Request;

class FakePaymentGateway implements PaymentGatewayInterface
{
    public function initiate(Payment $payment): array
    {
        return [
            'success' => true,
            'redirect_url' => route('payment.callback', [
                'gateway' => 'fake',
                'transaction_id' => 'fake_' . $payment->id . '_' . time(),
                'payment_id' => $payment->id,
            ]),
            'transaction_id' => 'fake_' . $payment->id . '_' . time(),
        ];
    }

    public function verify(Request $request): array
    {
        return [
            'success' => true,
            'transaction_id' => $request->get('transaction_id'),
            'reference_id' => 'ref_' . time(),
            'message' => 'پرداخت با موفقیت انجام شد.',
        ];
    }

    public function isDriver(string $driver): bool
    {
        return $driver === 'fake';
    }
}
