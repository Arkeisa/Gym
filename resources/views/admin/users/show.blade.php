@extends('gym.layouts.admin')

@section('title', 'جزئیات کاربر')

@section('header', 'پروفایل کاربر')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="p-2 rounded-lg hover:bg-gray-100 transition">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }} {{ $user->lastname }}</h1>
                <p class="text-sm text-gray-500" dir="ltr">{{ $user->email }}</p>
            </div>
        </div>
        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            ویرایش
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Profile Info --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">اطلاعات پروفایل</h2>
                </div>
                <div class="p-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-gray-500">نام</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">نام خانوادگی</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">{{ $user->lastname ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">ایمیل</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" dir="ltr">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">شماره تلفن</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900" dir="ltr">{{ $user->phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">تاریخ عضویت</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">{{ \Morilog\Jalali\Jalalian::fromCarbon($user->created_at)->format('Y/m/d H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">وضعیت</p>
                        <div class="mt-1">
                            @if($user->status === 'blocked')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">مسدود</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">فعال</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Subscriptions --}}
            <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">اشتراک‌ها</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">پکیج</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">وضعیت</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">تاریخ شروع</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">تاریخ پایان</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-600">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($user->subscriptions ?? [] as $subscription)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 font-medium text-gray-900">{{ $subscription->package->name ?? 'نامشخص' }}</td>
                                    <td class="px-6 py-3">
                                        @php
                                            $statusClass = match($subscription->status) {
                                                'active' => 'bg-emerald-100 text-emerald-700',
                                                'paused' => 'bg-red-100 text-red-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                                'expired' => 'bg-gray-100 text-gray-500',
                                                default => 'bg-gray-100 text-gray-600',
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
                                    <td class="px-6 py-3 text-gray-500 text-xs">{{ $subscription->starts_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->starts_at)->format('Y/m/d') : '—' }}</td>
                                    <td class="px-6 py-3 text-gray-500 text-xs">{{ $subscription->ends_at ? \Morilog\Jalali\Jalalian::fromCarbon($subscription->ends_at)->format('Y/m/d') : '—' }}</td>
                                    <td class="px-6 py-3 text-center">
                                        <a href="{{ route('admin.subscriptions.show', $subscription) }}" class="text-red-600 hover:text-red-700 text-xs font-semibold">مشاهده</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">اشتراکی وجود ندارد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Orders --}}
            <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">سفارشات</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">#</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">مبلغ</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">وضعیت</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-600">تاریخ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($user->orders ?? [] as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 text-gray-500">{{ $order->id }}</td>
                                    <td class="px-6 py-3 font-medium text-gray-900">{{ number_format($order->amount) }} تومان</td>
                                    <td class="px-6 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $order->status === 'completed' ? 'تکمیل شده' : 'در انتظار' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-500 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($order->created_at)->format('Y/m/d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400">سفارشی وجود ندارد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Roles --}}
            <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">نقش‌ها</h2>
                </div>
                <div class="p-6 space-y-2">
                    @forelse($user->roles ?? [] as $role)
                        @php
                            $badgeClass = match($role->slug) {
                                'super-admin' => 'bg-purple-100 text-purple-700',
                                'admin' => 'bg-blue-100 text-blue-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">{{ $role->name }}</span>
                    @empty
                        <p class="text-sm text-gray-400">نقشی تعریف نشده است.</p>
                    @endforelse
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">خلاصه فعالیت</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">اشتراک‌ها</span>
                        <span class="text-sm font-bold text-gray-900">{{ count($user->subscriptions ?? []) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">سفارشات</span>
                        <span class="text-sm font-bold text-gray-900">{{ count($user->orders ?? []) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">ویدیوهای مشاهده شده</span>
                        <span class="text-sm font-bold text-gray-900">{{ $user->video_views_count ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">افتخارات</span>
                        <span class="text-sm font-bold text-gray-900">{{ count($user->achievements ?? []) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
