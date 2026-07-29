@extends('gym.layouts.admin')

@section('title', 'مدیریت پکیج‌ها')

@section('header', 'پکیج‌ها')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">پکیج‌ها</h1>
            <p class="text-sm text-gray-500 mt-1">مدیریت پکیج‌های اشتراک باشگاه</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            افزودن پکیج
        </a>
    </div>

    {{-- Filters --}}
    <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 p-5">
        <form method="GET" action="{{ route('admin.packages.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="نام پکیج..." class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت</label>
                <select name="active" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>فعال</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>غیرفعال</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ویژه</label>
                <select name="featured" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">همه</option>
                    <option value="1" {{ request('featured') ? 'selected' : '' }}>ویژه</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 transition">فیلتر</button>
                <a href="{{ route('admin.packages.index') }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">پاک کردن</a>
            </div>
        </form>
    </div>

    {{-- Packages Grid --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($packages as $package)
            <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 overflow-hidden {{ $package->is_active ? '' : 'opacity-60' }}">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $package->name }}</h3>
                            @if($package->is_featured)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 mt-1">ویژه</span>
                            @endif
                        </div>
                        <span class="text-2xl font-bold text-red-600">{{ number_format($package->price) }}<span class="text-sm font-medium text-gray-500"> تومان</span></span>
                    </div>
                    @if($package->description)
                        <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ $package->description }}</p>
                    @endif
                    <div class="mt-4 flex items-center gap-4 text-xs text-gray-500">
                        <span>مدت: {{ $package->duration_days ?? '—' }} روز</span>
                        <span>اشتراک‌ها: {{ $package->subscriptions_count ?? 0 }}</span>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-6 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('admin.packages.toggleActive', $package) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs font-semibold px-3 py-1 rounded-full {{ $package->is_active ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                                {{ $package->is_active ? 'فعال' : 'غیرفعال' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.packages.toggleFeatured', $package) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs font-semibold px-3 py-1 rounded-full {{ $package->featured ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }} transition">
                                {{ $package->featured ? 'ویژه ★' : 'ویژه' }}
                            </button>
                        </form>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.packages.edit', $package) }}" class="p-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('آیا از حذف این پکیج اطمینان دارید؟')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 lg:col-span-3 rounded-xl bg-white shadow ring-1 ring-gray-950/5 px-6 py-12 text-center text-gray-400">
                پکیجی وجود ندارد.
            </div>
        @endforelse
    </div>

    <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 px-6 py-4">
        {{ $packages->withQueryString()->links() }}
    </div>
</div>
@endsection
