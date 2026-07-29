@extends('gym.layouts.admin')

@section('title', 'جدول زمانی اشتراک')

@section('header', 'جدول زمانی اشتراک')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">جدول زمانی اشتراک</h1>
            <p class="text-sm text-gray-400 mt-1">جزئیات و رویدادهای اشتراک</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 text-gray-300 hover:bg-gray-600 px-4 py-2.5 text-sm font-semibold transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    {{-- Subscription Info --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <h2 class="text-lg font-bold text-white mb-4">اطلاعات اشتراک</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <span class="text-sm font-medium text-gray-400">کاربر</span>
                <p class="mt-1 text-white font-semibold">{{ $subscription->user->name ?? 'نامشخص' }}</p>
                <p class="text-xs text-gray-400">{{ $subscription->user->email ?? '-' }}</p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">پکیج</span>
                <p class="mt-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-400">{{ $subscription->package->name ?? 'نامشخص' }}</span>
                </p>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">وضعیت</span>
                <div class="mt-1">
                    @php
                        $statusClass = match($subscription->status ?? 'active') {
                            'active' => 'bg-emerald-500/10 text-emerald-400',
                            'expired' => 'bg-red-500/10 text-red-400',
                            'cancelled' => 'bg-gray-500/10 text-gray-400',
                            default => 'bg-gray-500/10 text-gray-400',
                        };
                        $statusText = match($subscription->status ?? 'active') {
                            'active' => 'فعال',
                            'expired' => 'منقضی شده',
                            'cancelled' => 'لغو شده',
                            default => 'نامشخص',
                        };
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClass }}">{{ $statusText }}</span>
                </div>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-400">تاریخ شروع و پایان</span>
                <p class="mt-1 text-white text-sm">{{ \Morilog\Jalali\Jalalian::fromCarbon($subscription->starts_at)->format('Y/m/d') }} تا {{ \Morilog\Jalali\Jalalian::fromCarbon($subscription->expires_at)->format('Y/m/d') }}</p>
            </div>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <h2 class="text-lg font-bold text-white mb-4">رویدادها</h2>
        <div class="flow-root">
            <ul class="-mb-8">
                @forelse($events as $index => $event)
                    <li>
                        <div class="relative pb-8">
                            @unless($index === $events->count() - 1)
                                <span class="absolute top-4 right-4 -mr-px h-full w-0.5 bg-gray-700"></span>
                            @endunless
                            <div class="relative flex items-start gap-3">
                                <div class="relative">
                                    @php
                                        $eventColor = match($event->type ?? $event->action ?? '') {
                                            'created' => 'bg-emerald-400',
                                            'renewed' => 'bg-blue-400',
                                            'cancelled' => 'bg-red-400',
                                            'expired' => 'bg-gray-400',
                                            default => 'bg-red-400',
                                        };
                                    @endphp
                                    <div class="h-8 w-8 rounded-full {{ $eventColor }} flex items-center justify-center ring-8 ring-gray-950">
                                        <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div>
                                        <div class="text-sm font-semibold text-white">{{ $event->title ?? $event->description ?? $event->type ?? 'رویداد' }}</div>
                                        <p class="mt-0.5 text-sm text-gray-400">{{ \Morilog\Jalali\Jalalian::fromCarbon($event->created_at)->format('Y/m/d H:i') }}</p>
                                    </div>
                                    @if($event->details ?? $event->meta ?? null)
                                        <div class="mt-2 text-sm text-gray-400">{{ $event->details ?? $event->meta }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="text-center py-8 text-gray-500">رویدادی ثبت نشده است.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
