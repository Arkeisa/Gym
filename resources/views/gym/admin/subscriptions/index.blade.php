@extends('gym.layouts.admin')

@section('title', 'Subscriptions')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Subscriptions</h1>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700 p-4">
            <form method="GET" class="flex flex-wrap items-center gap-3">
                <div>
                    <select name="status" class="rounded-lg border border-gray-600 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <button type="submit" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-600 transition">Filter</button>
                @if(request('status'))
                    <a href="{{ route('admin.subscriptions.index') }}" class="text-sm text-gray-400 hover:text-gray-300">Clear</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-700 bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-400">User</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Package</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Status</th>
                        <th class="px-6 py-3 font-medium text-gray-400">Start Date</th>
                        <th class="px-6 py-3 font-medium text-gray-400">End Date</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($subscriptions as $subscription)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-700 text-sm font-medium text-gray-300">
                                        {{ strtoupper(substr($subscription->user->name ?? 'U', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ $subscription->user->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-400">{{ $subscription->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-white">{{ $subscription->package->name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-400">${{ number_format($subscription->package->price ?? 0, 2) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-emerald-500/20 text-emerald-700',
                                        'expired' => 'bg-gray-700 text-gray-300',
                                        'cancelled' => 'bg-red-500/20 text-red-700',
                                        'pending' => 'bg-red-500/20 text-red-700',
                                    ];
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusColors[$subscription->status] ?? 'bg-gray-700 text-gray-300' }}">
                                    {{ ucfirst($subscription->status ?? 'unknown') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $subscription->start_date?->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $subscription->end_date?->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.subscriptions.show', $subscription) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-500/20 transition">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">No subscriptions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($subscriptions, 'links'))
            <div class="border-t border-gray-700 px-6 py-3">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
