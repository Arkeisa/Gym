@extends('gym.layouts.admin')

@section('title', 'گزارش عضویت')

@section('header', 'گزارش عضویت')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">گزارش عضویت</h1>
        <p class="text-sm text-gray-400 mt-1">تحلیل عضویت‌ها و اشتراک‌ها</p>
    </div>

    {{-- Retention Rate Card --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-red-500/10 flex items-center justify-center">
                <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-400">نرخ حفظ اعضا</p>
                <p class="text-2xl font-bold text-white">{{ number_format($rate, 1) }}٪</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Monthly Signups --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-700">
                <h2 class="text-lg font-bold text-white">عضویت‌های ماهانه</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">ماه</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تعداد عضویت</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($monthlySignups as $item)
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-white font-medium">{{ $item->month ?? $item->period ?? '-' }}</td>
                                <td class="px-6 py-4 text-white font-semibold">{{ $item->count ?? $item->total ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-12 text-center text-gray-500">داده‌ای وجود ندارد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Package Breakdown --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-700">
                <h2 class="text-lg font-bold text-white">توزیع پکیج‌ها</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-900/50 border-b border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">پکیج</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">تعداد</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-400">درصد</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($packageBreakdown as $item)
                            <tr class="hover:bg-gray-700/50 transition">
                                <td class="px-6 py-4 text-white font-medium">{{ $item->name ?? $item->package_name ?? '-' }}</td>
                                <td class="px-6 py-4 text-white font-semibold">{{ $item->count ?? $item->total ?? 0 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-2 bg-gray-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-red-500 rounded-full" style="width: {{ $item->percentage ?? ($item->count / max($totalSignups ?? 1, 1) * 100) }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-400 w-10 text-left">{{ number_format($item->percentage ?? ($item->count / max($totalSignups ?? 1, 1) * 100), 1) }}٪</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-500">داده‌ای وجود ندارد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
