@extends('gym.layouts.admin')

@section('title', 'اعلان‌ها')

@section('header', 'اعلان‌ها')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">اعلان‌ها</h1>
            <p class="text-sm text-gray-400 mt-1">لیست اعلان‌های دریافتی</p>
        </div>
        @if($notifications->whereNull('read_at')->count() > 0)
            <form method="POST" action="{{ route('admin.notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    خواندن همه
                </button>
            </form>
        @endif
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="divide-y divide-gray-700">
            @forelse($notifications as $notification)
                <div class="flex items-start gap-4 px-6 py-4 {{ $notification->read_at ? 'bg-gray-800' : 'bg-red-500/5' }}">
                    <div class="w-2.5 h-2.5 rounded-full mt-2 flex-shrink-0 {{ $notification->read_at ? 'bg-gray-600' : 'bg-red-500' }}"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white">{{ $notification->data['title'] ?? 'اعلان جدید' }}</p>
                        <p class="text-sm text-gray-400 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="text-xs text-gray-500 mt-2">{{ \Morilog\Jalali\Jalalian::fromCarbon($notification->created_at)->format('Y/m/d H:i') }}</p>
                    </div>
                    @if(!$notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.markRead', $notification->id) }}">
                            @csrf
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300 font-medium whitespace-nowrap">خوانده شد</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <p class="text-sm">اعلانی وجود ندارد.</p>
                </div>
            @endforelse
        </div>
    </div>

    @if($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
