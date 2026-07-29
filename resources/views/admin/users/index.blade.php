@extends('gym.layouts.admin')

@section('title', 'مدیریت کاربران')

@section('header', 'مدیریت کاربران')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">لیست کاربران</h1>
            <p class="text-sm text-gray-500 mt-1">مدیریت تمام کاربران سیستم</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 p-5">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="نام یا ایمیل..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">نقش</label>
                <select name="role" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه نقش‌ها</option>
                    <option value="super-admin" {{ request('role') === 'super-admin' ? 'selected' : '' }}>مدیر ارشد</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>مدیر</option>
                    <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>عضو</option>
                    <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>عضو</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت</label>
                <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>فعال</option>
                    <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>مسدود</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">#</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">نام</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">ایمیل</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">نقش</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">وضعیت</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">تاریخ عضویت</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-600">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $users->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-medium text-gray-600">
                                        {{ mb_substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                        @if($user->lastname)
                                            <p class="text-xs text-gray-500">{{ $user->lastname }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600" dir="ltr">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $primaryRole = $user->roles->first();
                                    $roleSlug = $primaryRole ? $primaryRole->slug : 'member';
                                    $roleName = $primaryRole ? $primaryRole->name : 'عضو';
                                    $badgeClass = match($roleSlug) {
                                        'super-admin' => 'bg-purple-100 text-purple-700',
                                        'admin' => 'bg-blue-100 text-blue-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badgeClass }}">{{ $roleName }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->status === 'blocked')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">مسدود</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">فعال</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ \Morilog\Jalali\Jalalian::fromCarbon($user->created_at)->format('Y/m/d') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}" class="p-1.5 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition" title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="p-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition" title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-400">کاربری یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
