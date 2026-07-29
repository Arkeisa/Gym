@extends('layouts.member')

@section('title', 'سفارش #' . ($order->order_number ?? $order->id))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('member.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        بازگشت به سفارشات
    </a>

    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">سفارش #{{ $order->order_number ?? $order->id }}</h1>
            <p class="text-gray-500 mt-1">ثبت شده در {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
            {{ match($order->status) {
                'completed' => 'bg-green-100 text-green-700',
                'pending' => 'bg-yellow-100 text-yellow-700',
                'failed' => 'bg-red-100 text-red-700',
                'refunded' => 'bg-gray-100 text-gray-700',
                default => 'bg-gray-100 text-gray-600',
            } }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    {{-- Order Info --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">اطلاعات سفارش</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">شناسه سفارش</p>
                <p class="text-sm font-medium text-gray-900 mt-1">#{{ $order->order_number ?? $order->id }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">تاریخ</p>
                <p class="text-sm font-medium text-gray-900 mt-1">{{ $order->created_at->format('M j, Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">وضعیت</p>
                <p class="text-sm font-medium text-gray-900 mt-1">{{ ucfirst($order->status) }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">روش پرداخت</p>
                <p class="text-sm font-medium text-gray-900 mt-1">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</p>
            </div>
        </div>
    </div>

    {{-- Package Details --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">جزئیات پکیج</h2>
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-900">{{ $order->package->name ?? '-' }}</h3>
                <p class="text-sm text-gray-500 mt-0.5">{{ $order->package->duration_days ?? '-' }} روز دسترسی</p>
                @if($order->package->description)
                <p class="text-sm text-gray-600 mt-2">{{ $order->package->description }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Payment Info --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">خلاصه پرداخت</h2>
        <div class="space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">قیمت پکیج</span>
                <span class="text-gray-900">{{ number_format($order->package->price ?? 0, 2) }}</span>
            </div>
            @if($order->discount_amount && $order->discount_amount > 0)
            <div class="flex justify-between text-sm">
                <span class="text-green-600">تخفیف ({{ $order->discount_code ?? '' }})</span>
                <span class="text-green-600">-{{ number_format($order->discount_amount, 2) }}</span>
            </div>
            @endif
            <hr class="border-gray-100">
            <div class="flex justify-between">
                <span class="text-gray-900 font-bold">جمع پرداخت شده</span>
                <span class="text-indigo-600 font-bold text-lg">{{ number_format($order->amount, 2) }}</span>
            </div>
        </div>
    </div>

    {{-- Subscription Status --}}
    @if($order->subscription)
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">وضعیت اشتراک</h2>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 {{ $order->subscription->is_active ? 'bg-green-100' : 'bg-gray-100' }}">
                @if($order->subscription->is_active)
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                @else
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
            </div>
            <div>
                <p class="font-semibold text-gray-900">{{ $order->subscription->is_active ? 'فعال' : 'غیرفعال' }}</p>
                @if($order->subscription->is_active)
                <p class="text-sm text-gray-500 mt-0.5">انقضا {{ $order->subscription->ends_at->format('M j, Y') }}</p>
                @else
                <p class="text-sm text-gray-500 mt-0.5">منقضی شده {{ $order->subscription->ends_at->format('M j, Y') }}</p>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
