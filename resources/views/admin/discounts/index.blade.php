@extends('gym.layouts.admin')

@section('title', 'مدیریت کدهای تخفیف')

@section('header', 'کدهای تخفیف')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">کدهای تخفیف</h1>
            <p class="text-sm text-gray-400 mt-1">مدیریت کدهای تخفیف درصدی</p>
        </div>
        <a href="{{ route('admin.discounts.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            افزودن کد تخفیف
        </a>
    </div>

    {{-- Search --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <form method="GET" action="{{ route('admin.discounts.index') }}" class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجوی کد یا توضیحات..." class="flex-1 rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">جستجو</button>
        </form>
    </div>

    {{-- Discounts Table --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">کد</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">درصد تخفیف</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">اعتبار</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">حداقل مبلغ</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">استفاده</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($discounts as $discount)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <span class="font-mono font-semibold text-white" dir="ltr">{{ $discount->code }}</span>
                                @if($discount->description)
                                    <p class="text-xs text-gray-500 mt-0.5 max-w-[220px] truncate">{{ $discount->description }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-red-500/10 px-2.5 py-0.5 text-xs font-bold text-red-400">{{ rtrim(rtrim($discount->percentage, '0'), '.') }}%</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-300" dir="ltr">{{ $discount->start_date?->format('Y-m-d') }}</p>
                                <p class="text-xs text-gray-500" dir="ltr">تا {{ $discount->end_date?->format('Y-m-d') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.discounts.toggleActive', $discount) }}" method="POST" x-data>
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold transition cursor-pointer {{ $discount->is_active ? 'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20' : 'bg-gray-500/10 text-gray-400 hover:bg-gray-600' }}">
                                        {{ $discount->statusLabel() }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                {{ $discount->min_order_amount !== null ? formatToman($discount->min_order_amount) : '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full bg-blue-500/10 px-2.5 py-0.5 text-xs font-bold text-blue-400">
                                    {{ $discount->usages_count ?? 0 }}{{ $discount->max_uses !== null ? ' / ' . $discount->max_uses : '' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.discounts.edit', $discount) }}" class="p-1.5 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.discounts.destroy', $discount) }}" onsubmit="return confirm('آیا از حذف این کد تخفیف اطمینان دارید؟')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">کد تخفیفی ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($discounts->hasPages())
        <div class="flex justify-center">
            {{ $discounts->links() }}
        </div>
    @endif
</div>
@endsection
