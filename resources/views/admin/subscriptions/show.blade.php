@extends('gym.layouts.admin')

@section('title', 'جزئیات اشتراک')

@section('header', 'جزئیات اشتراک')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.subscriptions.index') }}" class="p-2 rounded-lg hover:bg-gray-700/50 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">اشتراک #{{ $subscription->id }}</h1>
            <p class="text-sm text-gray-400">{{ $subscription->user->name ?? 'نامشخص' }} — {{ $subscription->package->name ?? 'نامشخص' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            {{-- Subscription Info --}}
            <div class="rounded-xl bg-gray-800 border border-gray-700">
                <div class="border-b border-gray-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">اطلاعات اشتراک</h2>
                </div>
                <div class="p-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-gray-400">کاربر</p>
                        <div class="mt-1 flex items-center gap-2">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-700 text-xs font-medium text-gray-300">
                                {{ mb_substr($subscription->user->name ?? 'ک', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $subscription->user->name ?? 'نامشخص' }}</p>
                                <p class="text-xs text-gray-400" dir="ltr">{{ $subscription->user->email ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">پکیج</p>
                        <p class="mt-1 text-sm font-semibold text-white">{{ $subscription->package->name ?? 'نامشخص' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">وضعیت</p>
                        <div class="mt-1">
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
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">قیمت پکیج</p>
                        <p class="mt-1 text-sm font-semibold text-white">{{ number_format($subscription->package->price ?? 0) }} تومان</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">تاریخ شروع</p>
                        <p class="mt-1 text-sm font-semibold text-white">{{ $subscription->starts_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->starts_at)->format('Y/m/d H:i') : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">تاریخ پایان</p>
                        <p class="mt-1 text-sm font-semibold text-white">{{ $subscription->ends_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->ends_at)->format('Y/m/d H:i') : '—' }}</p>
                    </div>
                    @if($subscription->paused_at)
                        <div>
                            <p class="text-xs font-medium text-gray-400">تاریخ تعلیق</p>
                            <p class="mt-1 text-sm font-semibold text-red-400">{{ \Morilog\Jalali\Jalalian::fromCarbon($subscription->paused_at)->format('Y/m/d H:i') }}</p>
                        </div>
                    @endif
                    @if($subscription->cancelled_at)
                        <div>
                            <p class="text-xs font-medium text-gray-400">تاریخ لغو</p>
                            <p class="mt-1 text-sm font-semibold text-red-400">{{ \Morilog\Jalali\Jalalian::fromCarbon($subscription->cancelled_at)->format('Y/m/d H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Payments --}}
            <div class="rounded-xl bg-gray-800 border border-gray-700">
                <div class="border-b border-gray-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">پرداخت‌ها</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-900/50">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold text-gray-400">#</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-400">مبلغ</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-400">وضعیت</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-400">تاریخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse($subscription->payments ?? [] as $payment)
                                <tr class="hover:bg-gray-700/50">
                                    <td class="px-6 py-3 text-gray-400">{{ $payment->id }}</td>
                                    <td class="px-6 py-3 font-medium text-white">{{ number_format($payment->amount) }} تومان</td>
                                    <td class="px-6 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $payment->status === 'completed' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                                            {{ $payment->status === 'completed' ? 'تکمیل شده' : 'در انتظار' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-400 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($payment->created_at)->format('Y/m/d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">پرداختی ثبت نشده است.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Actions --}}
            <div class="rounded-xl bg-gray-800 border border-gray-700">
                <div class="border-b border-gray-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">عملیات</h2>
                </div>
                <div class="p-6 space-y-3">
                    @if($subscription->status !== 'active')
                        <form method="POST" action="{{ route('admin.subscriptions.activate', $subscription) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500 transition">فعال‌سازی</button>
                        </form>
                    @endif
                    @if($subscription->status === 'active')
                        <form method="POST" action="{{ route('admin.subscriptions.pause', $subscription) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">تعلیق</button>
                        </form>
                    @endif
                    @if($subscription->status === 'paused')
                        <form method="POST" action="{{ route('admin.subscriptions.resume', $subscription) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500 transition">از سرگیری</button>
                        </form>
                    @endif
                    @if(!in_array($subscription->status, ['cancelled', 'expired']))
                        <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription) }}" onsubmit="return confirm('آیا از لغو این اشتراک اطمینان دارید؟')">
                            @csrf
                            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">لغو اشتراک</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Extend --}}
            <div class="rounded-xl bg-gray-800 border border-gray-700">
                <div class="border-b border-gray-700 px-6 py-4">
                    <h2 class="text-lg font-semibold text-white">تمدید اشتراک</h2>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.subscriptions.extend', $subscription) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">تعداد روز</label>
                                <input type="number" name="days" value="30" min="1" max="365" class="w-full rounded-lg border border-gray-600 bg-gray-700 text-white px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition">تمدید</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
