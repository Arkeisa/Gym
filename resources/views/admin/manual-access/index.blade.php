@extends('gym.layouts.admin')

@section('title', 'مدیریت دسترسی دستی')

@section('header', 'دسترسی دستی')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">دسترسی دستی</h1>
            <p class="text-sm text-gray-400 mt-1">مدیریت اعطای دسترسی دستی به کاربران</p>
        </div>
    </div>

    {{-- Create Form --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 p-5">
        <h2 class="text-lg font-bold text-white mb-4">اعطای دسترسی جدید</h2>
        <form method="POST" action="{{ route('admin.manualAccess.store') }}">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">شناسه کاربر</label>
                    <input type="number" name="user_id" required placeholder="شناسه کاربر..." class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" value="{{ old('user_id') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">شناسه پکیج</label>
                    <input type="number" name="package_id" required placeholder="شناسه پکیج..." class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" value="{{ old('package_id') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">تاریخ انقضا</label>
                    <input type="datetime-local" name="expires_at" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" value="{{ old('expires_at') }}">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">اعطای دسترسی</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Grants Table --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-900/50 border-b border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">کاربر</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">پکیج</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">اعطاشده توسط</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">تاریخ اعطا</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-400">وضعیت</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($grants as $index => $grant)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $grants->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $grant->user->name ?? 'نامشخص' }}</p>
                                    <p class="text-xs text-gray-400">{{ $grant->user->email ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-400">{{ $grant->package->name ?? 'نامشخص' }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $grant->grantedBy->name ?? 'سیستم' }}</td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($grant->created_at)->format('Y/m/d H:i') }}</td>
                            <td class="px-6 py-4">
                                @if($grant->revoked)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-500/10 text-red-400">لغو شده</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400">فعال</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    @unless($grant->revoked)
                                        <form method="POST" action="{{ route('admin.manualAccess.revoke', $grant) }}" onsubmit="return confirm('آیا از لغو این دسترسی اطمینان دارید؟')" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="لغو دسترسی">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            </button>
                                        </form>
                                    @endunless
                                    <form method="POST" action="{{ route('admin.manualAccess.destroy', $grant) }}" onsubmit="return confirm('آیا از حذف این رکورد اطمینان دارید؟')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition" title="حذف">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">هیچ دسترسی دستی ثبت نشده است.</td>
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
