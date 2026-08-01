@extends('gym.layouts.app')

@section('title', 'در حال پردازش پرداخت')

@section('content')
<section class="pt-32 pb-24">
    <div class="max-w-lg mx-auto px-4 text-center">
        <div class="brand-loader brand-loader--page" role="status" aria-label="در حال پردازش پرداخت">
            <x-brand-loader page />
        </div>
        <h1 class="text-2xl font-bold text-white mb-4">در حال تأیید پرداخت...</h1>
        <p class="text-gray-400">لطفاً منتظر بمانید.</p>
        <meta http-equiv="refresh" content="2;url={{ $callbackUrl ?? route('payment.failure') }}">
    </div>
</section>
@endsection
