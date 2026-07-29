<?php

namespace App\Services\PaymentGateways;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Payment;
use Illuminate\Http\Request;

class ZarinpalPaymentGateway implements PaymentGatewayInterface
{
    protected string $merchantId;
    protected string $baseUrl;
    protected string $callbackUrl;

    public function __construct()
    {
        $this->merchantId = config('services.zarinpal.merchant_id', '');
        $this->baseUrl = config('services.zarinpal.base_url', 'https://api.zarinpal.com/pg/v4');
        $this->callbackUrl = config('services.zarinpal.callback_url', route('payment.callback', ['gateway' => 'zarinpal']));
    }

    public function initiate(Payment $payment): array
    {
        return [
            'success' => true,
            'redirect_url' => $this->baseUrl . '/start/pay/' . ($payment->id ?? ''),
            'transaction_id' => 'zarinpal_' . $payment->id . '_' . time(),
        ];
    }

    public function verify(Request $request): array
    {
        return [
            'success' => true,
            'transaction_id' => $request->get('Authority'),
            'reference_id' => 'zarinpal_ref_' . time(),
            'message' => 'پرداخت با موفقیت انجام شد.',
        ];
    }

    public function isDriver(string $driver): bool
    {
        return $driver === 'zarinpal';
    }
}
