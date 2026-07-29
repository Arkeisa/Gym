<?php

namespace App\Contracts;

use App\Models\Payment;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function initiate(Payment $payment): array;

    public function verify(Request $request): array;

    public function isDriver(string $driver): bool;
}
