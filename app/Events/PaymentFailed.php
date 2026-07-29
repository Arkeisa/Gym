<?php

namespace App\Events;

use App\Models\Payment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentFailed
{
    use Dispatchable, SerializesModels;

    public Payment $payment;
    public Order $order;
    public User $user;
    public string $message;

    public function __construct(Payment $payment, Order $order, User $user, string $message)
    {
        $this->payment = $payment;
        $this->order = $order;
        $this->user = $user;
        $this->message = $message;
    }
}
