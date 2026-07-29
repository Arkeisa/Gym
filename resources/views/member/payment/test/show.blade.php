@extends('layouts.member')

@section('title', 'پرداخت آزمایشی')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16">
    <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-red-400 transition-colors">خانه</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('member.cart.index') }}" class="hover:text-red-400 transition-colors">سبد خرید</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-white font-medium">پرداخت آزمایشی</span>
    </nav>

    {{-- Test Mode Warning --}}
    <div class="bg-amber-500/10 border border-amber-500/20 rounded-2xl p-5 mb-6">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-full bg-amber-500/15 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-bold text-amber-400 bg-amber-500/15 px-2.5 py-0.5 rounded-full tracking-wide">حالت آزمایشی</span>
                </div>
                <h2 class="text-lg font-bold text-white mb-1">درگاه پرداخت آزمایشی</h2>
                <p class="text-sm text-amber-300/70">هیچ مبلغ واقعی جابه‌جا نمی‌شود. این صفحه فقط برای تست خرید و فعال‌شدن دسترسی پکیج است.</p>
            </div>
        </div>
    </div>

    {{-- Order Summary --}}
    <div class="bg-[#181b22] rounded-3xl border border-white/5 p-6 mb-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-bold text-white">خلاصه سفارش</h2>
            <span class="text-xs text-gray-500">شماره سفارش: {{ $order->id }}</span>
        </div>

        <div class="border-b border-white/5 pb-4 mb-4">
            <div class="flex justify-between text-sm text-gray-400 mb-1">
                <span>نام کاربر</span>
                <span class="text-white font-medium">{{ $order->name }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-400">
                <span>وضعیت سفارش</span>
                <span class="text-amber-400 font-medium">{{ \App\Models\Order::statusLabel($order->status) }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-400 mt-1">
                <span>وضعیت پرداخت</span>
                <span class="text-amber-400 font-medium">
                    @switch($payment->status)
                        @case('pending') در انتظار پرداخت @break
                        @case('paid') پرداخت شده @break
                        @case('failed') ناموفق @break
                        @default {{ $payment->status }}
                    @endswitch
                </span>
            </div>
        </div>

        <div class="space-y-3 mb-5">
            @foreach($order->items as $item)
                <div class="flex justify-between items-center text-sm py-2 border-b border-white/5 last:border-0">
                    <div class="flex items-center gap-3">
                        <span class="text-gray-400">{{ $item->package_name ?: $item->title }}</span>
                    </div>
                    <span class="text-white font-medium">{{ number_format((float)$item->original_price, 0) }} تومان</span>
                </div>
            @endforeach
        </div>

        <div class="border-t border-white/10 pt-4 space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">تعداد پکیج‌ها</span>
                <span class="text-white font-medium">{{ $order->items->count() }}</span>
            </div>
            @if((float)$order->discount_amount > 0)
            <div class="flex justify-between text-sm">
                <span class="text-emerald-400">تخفیف</span>
                <span class="text-emerald-400 font-medium">-{{ number_format((float)$order->discount_amount, 0) }} تومان</span>
            </div>
            @endif
            <div class="flex justify-between mt-2 pt-2 border-t border-white/5">
                <span class="text-white font-bold">جمع کل</span>
                <span class="text-red-400 font-bold text-xl">{{ number_format((float)$order->final_total, 0) }} <span class="text-xs font-medium text-gray-500">تومان</span></span>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="space-y-3">
        {{-- Success --}}
        <form method="POST" action="{{ route('member.payment.test.success', ['order' => $order->id]) }}" x-data="{ submitting: false }" @submit.prevent="submitting = true; $el.submit()" class="block">
            @csrf
            <button type="submit" :disabled="submitting"
                class="w-full py-4 bg-emerald-600 hover:bg-emerald-500 disabled:bg-emerald-600/50 text-white font-bold rounded-2xl transition-all shadow-lg shadow-emerald-600/25 flex items-center justify-center gap-2 text-base">
                <span x-show="!submitting">
                    <svg class="w-5 h-5 inline ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    پرداخت آزمایشی موفق
                </span>
                <span x-show="submitting" class="flex items-center gap-2">
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    در حال پردازش...
                </span>
            </button>
        </form>

        {{-- Failure --}}
        <form method="POST" action="{{ route('member.payment.test.fail', ['order' => $order->id]) }}" x-data="{ submitting: false }" @submit.prevent="submitting = true; $el.submit()" class="block">
            @csrf
            <button type="submit" :disabled="submitting"
                class="w-full py-3.5 bg-red-600/20 hover:bg-red-600/30 disabled:opacity-50 text-red-400 font-medium rounded-2xl transition-all border border-red-600/20 flex items-center justify-center gap-2 text-sm">
                <span x-show="!submitting">
                    <svg class="w-4 h-4 inline ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    شبیه‌سازی پرداخت ناموفق
                </span>
                <span x-show="submitting" class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    در حال پردازش...
                </span>
            </button>
        </form>

        {{-- Cancel --}}
        <form method="POST" action="{{ route('member.payment.test.cancel', ['order' => $order->id]) }}" x-data="{ submitting: false }" @submit.prevent="submitting = true; $el.submit()" class="block">
            @csrf
            <button type="submit" :disabled="submitting"
                class="w-full py-3.5 bg-white/5 hover:bg-white/10 disabled:opacity-50 text-gray-300 font-medium rounded-2xl transition-all border border-white/10 flex items-center justify-center gap-2 text-sm">
                <span x-show="!submitting">
                    <svg class="w-4 h-4 inline ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    انصراف از پرداخت
                </span>
                <span x-show="submitting" class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    در حال پردازش...
                </span>
            </button>
        </form>
    </div>
</section>
@endsection
