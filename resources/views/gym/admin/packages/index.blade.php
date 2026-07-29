@extends('gym.layouts.admin')

@section('title', 'پکیج‌ها')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">پکیج‌ها</h1>
        <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            ایجاد پکیج
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700 p-4">
            <form method="GET" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو..."
                    class="rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-sm text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                <select name="active" class="rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-sm text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>فعال</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>غیرفعال</option>
                </select>
                <button type="submit" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-600 transition">فیلتر</button>
                @if(request()->hasAny(['search', 'active']))
                    <a href="{{ route('admin.packages.index') }}" class="text-sm text-gray-400 hover:text-gray-300">پاک کردن</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead class="border-b border-gray-700 bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-400">نام</th>
                        <th class="px-6 py-3 font-medium text-gray-400">قیمت</th>
                        <th class="px-6 py-3 font-medium text-gray-400">مدت</th>
                        <th class="px-6 py-3 font-medium text-gray-400">وضعیت</th>
                        <th class="px-6 py-3 font-medium text-gray-400">ویژه</th>
                        <th class="px-6 py-3 font-medium text-gray-400">اعضا</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($packages as $package)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($package->thumbnail_path)
                                        <div class="h-10 w-16 shrink-0 overflow-hidden rounded bg-gray-700">
                                            <img src="{{ asset('uploads/' . $package->thumbnail_path) }}" class="h-full w-full object-cover" alt="{{ $package->name }}">
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-white">{{ $package->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $package->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-white">{{ number_format($package->price) }} تومان</span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $package->duration_days ? $package->duration_days . ' روز' : '---' }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.packages.toggleActive', $package) }}" method="POST" x-data>
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold transition cursor-pointer {{ $package->is_active ? 'bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30' : 'bg-gray-700 text-gray-400 hover:bg-gray-600' }}">
                                        {{ $package->is_active ? 'فعال' : 'غیرفعال' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.packages.toggleFeatured', $package) }}" method="POST" x-data>
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-yellow-500 hover:text-yellow-400 transition cursor-pointer">
                                        @if($package->featured)
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $package->subscriptions_count ?? 0 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.packages.edit', $package) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-300 hover:bg-gray-700/50 transition">ویرایش</a>
                                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" x-data @submit.prevent="if(confirm('آیا از حذف این پکیج مطمئن هستید؟')) $el.submit()">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-400 hover:bg-red-500/10 transition">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">هیچ پکیجی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($packages, 'links'))
            <div class="border-t border-gray-700 px-6 py-3">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
