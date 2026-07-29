@extends('gym.layouts.admin')

@section('title', 'مدیریت اشتراک‌ها')

@section('header', 'اشتراک‌ها')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">اشتراک‌ها</h1>
        <p class="text-sm text-gray-400 mt-1">مدیریت اشتراک‌های کاربران</p>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="نام یا ایمیل..." class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">وضعیت</label>
                <select name="status" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
                    <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>معلق</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>منقضی</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">از تاریخ</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.subscriptions.index') }}" class="rounded-lg bg-gray-700 text-gray-300 hover:bg-gray-600 px-4 py-2 text-sm font-semibold transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Subscriptions Table --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">پکیج</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ شروع</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ پایان</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($subscriptions as $index => $subscription)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-400">{{ $subscriptions->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-700 text-xs font-medium text-gray-300">
                                        {{ mb_substr($subscription->user->name ?? 'ک', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-white">{{ $subscription->user->name ?? 'نامشخص' }}</p>
                                        <p class="text-xs text-gray-400" dir="ltr">{{ $subscription->user->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-white">{{ $subscription->package->name ?? 'نامشخص' }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClass = match($subscription->status) {
                                        'active' => 'bg-emerald-500/10 text-emerald-400',
                                        'paused' => 'bg-red-500/10 text-red-400',
                                        'cancelled' => 'bg-red-500/10 text-red-400',
                                        'expired' => 'bg-gray-500/10 text-gray-400',
                                        default => 'bg-gray-500/10 text-gray-400',
                                    };
                                    $statusText = match($subscription->status) {
                                        'active' => 'فعال',
                                        'paused' => 'معلق',
                                        'cancelled' => 'لغو شده',
                                        'expired' => 'منقضی',
                                        default => $subscription->status,
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $subscription->starts_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->starts_at)->format('Y/m/d') : '—' }}</td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $subscription->ends_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->ends_at)->format('Y/m/d') : '—' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center">
                                    <a href="{{ route('admin.subscriptions.show', $subscription) }}" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">اشتراکی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-700">
            {{ $subscriptions->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
