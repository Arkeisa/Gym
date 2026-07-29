@extends('gym.layouts.admin')

@section('title', 'گزارش درآمد')

@section('header', 'گزارش درآمد')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">گزارش درآمد</h1>
        <p class="text-sm text-gray-400 mt-1">تحلیل و بررسی درآمد سایت</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">کل درآمد</p>
                    <p class="text-lg font-bold text-white">{{ number_format($totalRevenue) }} تومان</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">تعداد تراکنش‌ها</p>
                    <p class="text-lg font-bold text-white">{{ number_format($totalTransactions) }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-red-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">میانگین تراکنش</p>
                    <p class="text-lg font-bold text-white">{{ number_format($averageTransaction) }} تومان</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Date Filter --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="GET" action="{{ route('admin.reports.revenue') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">از تاریخ</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-1">تا تاریخ</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.reports.revenue') }}" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Revenue Table --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-700">
            <h2 class="text-lg font-bold text-white">جزئیات درآمد</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">دوره</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">مبلغ کل</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تعداد تراکنش</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($revenue as $index => $item)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-white font-medium">{{ $item->period ?? $item->date ?? '-' }}</td>
                            <td class="px-6 py-4 text-white font-semibold">{{ number_format($item->total ?? 0) }} تومان</td>
                            <td class="px-6 py-4 text-gray-300">{{ $item->transaction_count ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">داده‌ای برای نمایش وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection