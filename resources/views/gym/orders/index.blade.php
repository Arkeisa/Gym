@extends('layouts.member')

@section('title', 'تاریخچه سفارشات')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">تاریخچه سفارشات</h1>
        <p class="text-gray-600 mt-1">تمام سفارشات و اشتراک‌های گذشته خود را مشاهده کنید.</p>
    </div>

    @if($orders && $orders->count())
    {{-- Desktop Table --}}
    <div class="hidden md:block bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">شناسه سفارش</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">تاریخ</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">پکیج</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">مبلغ</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">وضعیت</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="window.location='{{ route('member.orders.show', $order->id) }}'">
                    <td class="px-6 py-4">
                        <span class="text-sm font-mono text-gray-900">#{{ $order->order_number ?? $order->id }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-gray-600">{{ $order->created_at->format('M j, Y') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-medium text-gray-900">{{ $order->package->name ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-semibold text-gray-900">{{ formatTomanPlain($order->amount) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ match($order->status) {
                                'completed' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'failed' => 'bg-red-100 text-red-700',
                                'refunded' => 'bg-gray-100 text-gray-700',
                                default => 'bg-gray-100 text-gray-600',
                            } }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden space-y-3">
        @foreach($orders as $order)
        <a href="{{ route('member.orders.show', $order->id) }}" class="block bg-white rounded-2xl border border-gray-200 shadow-sm p-4 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-mono text-gray-900">#{{ $order->order_number ?? $order->id }}</p>
                    <p class="text-sm text-gray-600 mt-0.5">{{ $order->package->name ?? '-' }}</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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
            <div class="flex items-center justify-between mt-3">
                <span class="text-xs text-gray-400">{{ $order->created_at->format('M j, Y') }}</span>
                <span class="text-sm font-bold text-gray-900">{{ formatTomanPlain($order->amount) }}</span>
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
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <h3 class="text-lg font-semibold text-gray-900 mt-4">هنوز سفارشی ثبت نشده</h3>
        <p class="text-gray-500 mt-1">تاریخچه سفارشات شما پس از اولین خرید در اینجا نمایش داده خواهد شد.</p>
        <a href="{{ route('packages.index') }}" class="inline-block mt-4 px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">مشاهده پکیج‌ها</a>
    </div>
    @endif
</div>
@endsection
