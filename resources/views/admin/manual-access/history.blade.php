@extends('gym.layouts.admin')

@section('title', 'تاریخچه دسترسی کاربر')

@section('header', 'تاریخچه دسترسی')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">تاریخچه دسترسی</h1>
            <p class="text-sm text-gray-400 mt-1">{{ $user->name }} ({{ $user->email }})</p>
        </div>
        <a href="{{ route('admin.manualAccess.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    {{-- User Info Card --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-red-400 to-red-500 flex items-center justify-center text-white text-lg font-bold">
                {{ mb_substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-white">{{ $user->name }}</h2>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    {{-- Grants Table --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">پکیج</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">اعطاشده توسط</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ اعطا</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ انقضا</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($grants as $index => $grant)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $grants->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-400">{{ $grant->package->name ?? 'نامشخص' }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $grant->grantedBy->name ?? 'سیستم' }}</td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($grant->created_at)->format('Y/m/d H:i') }}</td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $grant->expires_at ? \Morilog\Jalali\Jalalian::fromCarbon($grant->expires_at)->format('Y/m/d H:i') : 'بدون محدودیت' }}</td>
                            <td class="px-6 py-4">
                                @if($grant->revoked)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/10 text-red-400">لغو شده</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">فعال</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">هیچ سابقه دسترسی وجود ندارد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-700">
            {{ $grants->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
