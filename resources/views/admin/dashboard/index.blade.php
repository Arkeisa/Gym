@extends('gym.layouts.admin')

@section('title', 'داشبورد مدیریت')

@section('header', 'داشبورد مدیریت')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm text-gray-400">خوش آمدید، {{ auth()->user()->name }}</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-blue-500/10">
                        <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">کل کاربران</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['total_users']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-500/10">
                        <svg class="h-6 w-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">اعضای فعال</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['active_members']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-violet-500/10">
                        <svg class="h-6 w-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">اشتراک‌های فعال</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['active_subscriptions']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-red-500/10">
                        <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">درآمد کل</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['revenue']) }} تومان</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-rose-500/10">
                        <svg class="h-6 w-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">پرداخت‌های در انتظار</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['pending_payments']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10">
                        <svg class="h-6 w-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">ویدیوهای منتشر شده</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['published_videos']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-indigo-500/10">
                        <svg class="h-6 w-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">پکیج‌های فعال</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['active_packages']) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    @if(count($quickActions) > 0)
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <h2 class="text-lg font-semibold text-white mb-4">دسترسی سریع</h2>
        <div class="flex flex-wrap gap-3">
            @foreach($quickActions as $action)
                <a href="{{ $action['route'] }}" class="inline-flex items-center gap-2 rounded-lg bg-{{ $action['color'] }}-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-{{ $action['color'] }}-500 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    {{ $action['label'] }}
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Tables --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Recent Payments --}}
        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">پرداخت‌های اخیر</h2>
            </div>
            <div class="divide-y divide-gray-700">
                @forelse($recentPayments as $p)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div>
                            <p class="text-sm font-medium text-white">#{{ $p->id }}</p>
                            <p class="text-xs text-gray-400">{{ number_format($p->amount) }} تومان</p>
                        </div>
                        <p class="text-xs text-gray-500">{{ \Morilog\Jalali\Jalalian::fromCarbon(\Carbon\Carbon::parse($p->paid_at))->format('Y/m/d H:i') }}</p>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-gray-500">پرداختی وجود ندارد.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
