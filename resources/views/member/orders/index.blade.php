@extends('layouts.member')

@section('title', 'تاریخچه سفارشات')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">تاریخچه سفارشات</h1>
        <p class="text-gray-400 mt-1">تمام سفارشات و اشتراک‌های گذشته خود را مشاهده کنید.</p>
    </div>

    @if($orders && $orders->count())
    {{-- Desktop Table --}}
    <div class="hidden md:block bg-[#181b22] rounded-2xl border border-white/5 overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500">شناسه سفارش</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500">تاریخ</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500">پکیج</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500">مبلغ</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500">وضعیت</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($orders as $order)
                <tr class="hover:bg-white/[0.03] transition cursor-pointer" onclick="window.location='{{ route('member.orders.show', $order->id) }}'">
                    <td class="px-6 py-4">
                        <span class="text-sm font-mono text-white">#{{ $order->order_number ?? $order->id }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-gray-400">{{ \Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium text-white">{{ $order->items->first()->package_name ?? $order->items->first()->title ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-semibold text-white">{{ number_format($order->final_total, 0) }} تومان</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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
                    </td>
                    <td class="px-6 py-4 text-left">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden space-y-3">
        @foreach($orders as $order)
        <a href="{{ route('member.orders.show', $order->id) }}" class="block bg-[#181b22] rounded-2xl border border-white/5 p-4 hover:border-white/10 transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-mono text-white">#{{ $order->order_number ?? $order->id }}</p>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $order->items->first()->package_name ?? $order->items->first()->title ?? '-' }}</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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
            <div class="flex items-center justify-between mt-3">
                <span class="text-xs text-gray-500">{{ \Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d') }}</span>
                <span class="text-sm font-bold text-white">{{ number_format($order->final_total, 0) }} تومان</span>
            </div>
        </a>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
    @endif

    @else
    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-12 text-center">
        <svg class="w-16 h-16 text-gray-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <h3 class="text-lg font-semibold text-white mt-4">هنوز سفارشی ثبت نشده</h3>
        <p class="text-gray-500 mt-1">تاریخچه سفارشات شما پس از اولین خرید در اینجا نمایش داده خواهد شد.</p>
        <a href="{{ route('packages.index') }}" class="inline-block mt-4 px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">مشاهده پکیج‌ها</a>
    </div>
    @endif
</div>
@endsection
