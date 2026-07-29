@extends('gym.layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Dashboard</h1>
            <p class="text-sm text-gray-400">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Package
            </a>
            <a href="{{ route('admin.videos.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                Add Video
            </a>
            <a href="{{ route('admin.photos.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Review Photos
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-blue-500/20">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Total Users</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['total_users'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-emerald-600 font-medium">+{{ $stats['users_trend'] ?? 0 }}%</span>
                    <span class="text-gray-400">from last month</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-500/20">
                        <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Active Members</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['active_members'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-emerald-600 font-medium">+{{ $stats['members_trend'] ?? 0 }}%</span>
                    <span class="text-gray-400">from last month</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-violet-500/20">
                        <svg class="h-6 w-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Active Subscriptions</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['active_subscriptions'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-emerald-600 font-medium">+{{ $stats['subscriptions_trend'] ?? 0 }}%</span>
                    <span class="text-gray-400">from last month</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-red-500/20">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Revenue</p>
                        <p class="text-2xl font-bold text-white">${{ number_format($stats['revenue'] ?? 0, 2) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-emerald-600 font-medium">+{{ $stats['revenue_trend'] ?? 0 }}%</span>
                    <span class="text-gray-400">from last month</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-rose-500/20">
                        <svg class="h-6 w-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Pending Payments</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['pending_payments'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-rose-600 font-medium">{{ $stats['pending_payments_trend'] ?? 0 }}</span>
                    <span class="text-gray-400">pending</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-cyan-500/20">
                        <svg class="h-6 w-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Published Videos</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['published_videos'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-emerald-600 font-medium">+{{ $stats['videos_trend'] ?? 0 }}</span>
                    <span class="text-gray-400">this month</span>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-gray-800 border border-gray-700">
            <div class="p-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-red-500/20">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-400">Photos Pending Review</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($stats['pending_photos'] ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-1 text-xs">
                    <span class="text-red-600 font-medium">{{ $stats['pending_photos'] ?? 0 }}</span>
                    <span class="text-gray-400">awaiting review</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Recent Subscriptions</h2>
            </div>
            <div class="divide-y divide-gray-700">
                @forelse($recentSubscriptions ?? [] as $sub)
                    <div class="flex items-center justify-between px-6 py-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-700 text-sm font-medium text-gray-300">
                                {{ strtoupper(substr($sub->user->name ?? 'U', 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-white">{{ $sub->user->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ $sub->package->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $sub->status === 'active' ? 'bg-emerald-500/20 text-emerald-700' : 'bg-gray-700 text-gray-300' }}">
                                {{ ucfirst($sub->status ?? 'unknown') }}
                            </span>
                            <p class="mt-0.5 text-xs text-gray-400">{{ $sub->created_at?->diffForHumans() ?? '' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-gray-400">No recent subscriptions.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
