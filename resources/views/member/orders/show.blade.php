@extends('layouts.member')

@section('title', 'سفارش #' . ($order->order_number ?? $order->id))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('member.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-white transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        بازگشت به سفارشات
    </a>

    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">سفارش #{{ $order->order_number ?? $order->id }}</h1>
            <p class="text-gray-500 mt-1">ثبت شده در {{ \Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d H:i') }}</p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
            {{ match($order->status) {
                'completed' => 'bg-emerald-500/15 text-emerald-400',
                'pending' => 'bg-amber-500/15 text-amber-400',
                'failed' => 'bg-red-500/15 text-red-400',
                'refunded' => 'bg-gray-500/15 text-gray-400',
                default => 'bg-gray-500/15 text-gray-400',
            } }}">
            {{ match($order->status) {
                'completed' => 'تکمیل شده',
                'pending' => 'در انتظار',
                'failed' => 'ناموفق',
                'refunded' => 'بازپرداخت شده',
                default => $order->status,
            } }}
        </span>
    </div>

    {{-- Order Info --}}
    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
        <h2 class="text-lg font-bold text-white mb-4">اطلاعات سفارش</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500">شناسه سفارش</p>
                <p class="text-sm font-medium text-white mt-1">#{{ $order->order_number ?? $order->id }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">تاریخ</p>
                <p class="text-sm font-medium text-white mt-1">{{ \Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">وضعیت</p>
                <p class="text-sm font-medium text-white mt-1">
                    {{ match($order->status) {
                        'completed' => 'تکمیل شده',
                        'pending' => 'در انتظار',
                        'failed' => 'ناموفق',
                        'refunded' => 'بازپرداخت شده',
                        default => $order->status,
                    } }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-500">روش پرداخت</p>
                <p class="text-sm font-medium text-white mt-1">{{ $order->payment ? ucfirst(str_replace('_', ' ', $order->payment->provider ?? 'نامشخص')) : 'نامشخص' }}</p>
            </div>
        </div>
    </div>

    {{-- Order Items --}}
    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
        <h2 class="text-lg font-bold text-white mb-4">اقلام سفارش</h2>
        <div class="space-y-4">
            @foreach($order->items as $item)
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-500/10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-white">{{ $item->package_name ?? $item->title }}</h3>
                    @if($item->package_description)
                    <p class="text-sm text-gray-400 mt-0.5">{{ $item->package_description }}</p>
                    @endif
                    @if($item->package_duration_days)
                    <p class="text-xs text-gray-500 mt-1">{{ $item->package_duration_days }} روز دسترسی</p>
                    @endif
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-white">{{ number_format($item->price, 0) }} تومان</p>
                    @if($item->discount_percentage)
                    <p class="text-xs text-emerald-400">تخفیف {{ $item->discount_percentage }}%</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Payment Summary --}}
    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
        <h2 class="text-lg font-bold text-white mb-4">خلاصه پرداخت</h2>
        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">جمع اقلام</span>
                <span class="text-white">{{ number_format($order->subtotal, 0) }} تومان</span>
            </div>
            @if($order->discount_amount && $order->discount_amount > 0)
            <div class="flex justify-between text-sm">
                <span class="text-emerald-400">تخفیف {{ $order->discount_code ? '(' . $order->discount_code . ')' : '' }}</span>
                <span class="text-emerald-400">-{{ number_format($order->discount_amount, 0) }} تومان</span>
            </div>
            @endif
            @if($order->delivery_cost && $order->delivery_cost > 0)
            <div class="flex justify-between text-sm">
                <span class="text-gray-400">هزینه ارسال</span>
                <span class="text-white">{{ number_format($order->delivery_cost, 0) }} تومان</span>
            </div>
            @endif
            <hr class="border-white/5">
            <div class="flex justify-between">
                <span class="text-white font-bold">جمع پرداخت شده</span>
                <span class="text-red-400 font-bold text-lg">{{ number_format($order->final_total, 0) }} تومان</span>
            </div>
        </div>
    </div>

    {{-- Subscription Status --}}
    @if($order->subscription)
    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
        <h2 class="text-lg font-bold text-white mb-4">وضعیت اشتراک</h2>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 {{ $order->subscription->is_active ? 'bg-emerald-500/15' : 'bg-white/5' }}">
                @if($order->subscription->is_active)
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                @else
                <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
            </div>
            <div>
                <p class="font-semibold text-white">{{ $order->subscription->is_active ? 'فعال' : 'غیرفعال' }}</p>
                @if($order->subscription->ends_at)
                <p class="text-sm text-gray-400 mt-0.5">
                    {{ $order->subscription->is_active ? 'انقضا' : 'منقضی شده' }} {{ \Morilog\Jalali\Jalalian::fromCarbon($order->subscription->ends_at)->format('Y/m/d') }}
                </p>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
