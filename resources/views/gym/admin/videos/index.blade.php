@extends('gym.layouts.admin')

@section('title', 'ویدیوها')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">ویدیوها</h1>
            <p class="text-sm text-gray-400 mt-1">مدیریت ویدیوهای آموزشی</p>
        </div>
        <a href="{{ route('admin.videos.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            آپلود ویدیو
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700 p-4">
            <form method="GET" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="جستجو..."
                    class="rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-sm text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                <select name="published" class="rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-sm text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="1" {{ request('published') === '1' ? 'selected' : '' }}>منتشر شده</option>
                    <option value="0" {{ request('published') === '0' ? 'selected' : '' }}>پیش‌نویس</option>
                </select>
                <select name="processing_status" class="rounded-lg border border-gray-600 bg-gray-700 px-3 py-2 text-sm text-white shadow-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                    <option value="">همه پردازش‌ها</option>
                    <option value="pending" {{ request('processing_status') === 'pending' ? 'selected' : '' }}>در انتظار</option>
                    <option value="processing" {{ request('processing_status') === 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                    <option value="completed" {{ request('processing_status') === 'completed' ? 'selected' : '' }}>تکمیل شده</option>
                    <option value="failed" {{ request('processing_status') === 'failed' ? 'selected' : '' }}>خطا</option>
                </select>
                <button type="submit" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-gray-300 hover:bg-gray-600 transition">فیلتر</button>
                @if(request()->hasAny(['search', 'published', 'processing_status']))
                    <a href="{{ route('admin.videos.index') }}" class="text-sm text-gray-400 hover:text-gray-300">پاک کردن</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto" x-data="videoStatusPoller()" x-init="init()">
            <table class="w-full text-right text-sm">
                <thead class="border-b border-gray-700 bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 font-medium text-gray-400">#</th>
                        <th class="px-6 py-3 font-medium text-gray-400">ویدیو</th>
                        <th class="px-6 py-3 font-medium text-gray-400">مدت زمان</th>
                        <th class="px-6 py-3 font-medium text-gray-400">وضعیت</th>
                        <th class="px-6 py-3 font-medium text-gray-400">پردازش</th>
                        <th class="px-6 py-3 font-medium text-gray-400">دسته‌بندی</th>
                        <th class="px-6 py-3 font-medium text-gray-400">تاریخ</th>
                        <th class="px-6 py-3 font-medium text-gray-400">دسترسی</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-400">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($videos as $index => $video)
                        <tr class="hover:bg-gray-700/50 transition" data-video-id="{{ $video->id }}">
                            <td class="px-6 py-4 text-gray-500 text-xs">{{ $videos->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="js-cover h-12 w-20 shrink-0 overflow-hidden rounded-lg bg-gray-700">
                                        @if($video->thumbnail_path)
                                            <img src="{{ asset('uploads/' . $video->thumbnail_path) }}" class="h-full w-full object-cover" alt="{{ $video->title }}">
                                        @else
                                            <div class="js-cover-placeholder flex h-full items-center justify-center text-gray-400">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">{{ $video->title }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-300 text-sm">{{ $video->formatted_duration ?? '---' }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $pubStatus = $video->publication_status ?? 'draft';
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                    {{ $pubStatus === 'published' ? 'bg-emerald-500/20 text-emerald-400' : '' }}
                                    {{ $pubStatus === 'draft' ? 'bg-gray-600 text-gray-300' : '' }}
                                    {{ $pubStatus === 'unpublished' ? 'bg-yellow-500/20 text-yellow-400' : '' }}">
                                    {{ match($pubStatus) { 'published' => 'منتشر شده', 'draft' => 'پیش‌نویس', 'unpublished' => 'غیرمنتشر', default => 'نامشخص' } }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $procStatus = $video->processing_status ?? 'pending';
                                @endphp
                                <span class="js-processing-status inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                    {{ $procStatus === 'completed' ? 'bg-emerald-500/20 text-emerald-400' : '' }}
                                    {{ $procStatus === 'processing' ? 'bg-blue-500/20 text-blue-400' : '' }}
                                    {{ $procStatus === 'pending' ? 'bg-gray-600 text-gray-300' : '' }}
                                    {{ $procStatus === 'failed' ? 'bg-red-500/20 text-red-400' : '' }}"
                                    data-status="{{ $procStatus }}">
                                    {{ match($procStatus) { 'completed' => 'تکمیل شده', 'processing' => 'در حال پردازش', 'pending' => 'در انتظار', 'failed' => 'خطا', default => 'نامشخص' } }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($video->categories->take(2) as $cat)
                                        <span class="inline-flex items-center rounded bg-gray-700 px-1.5 py-0.5 text-[10px] font-medium text-gray-300">{{ $cat->name }}</span>
                                    @endforeach
                                    @if($video->categories->count() > 2)
                                        <span class="inline-flex items-center rounded bg-gray-700 px-1.5 py-0.5 text-[10px] font-medium text-gray-300">+{{ $video->categories->count() - 2 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs whitespace-nowrap">{{ \Morilog\Jalali\Jalalian::fromCarbon($video->created_at)->format('Y/m/d') }}</td>
                            <td class="px-6 py-4">
                                @if($video->is_free)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs font-medium text-emerald-400 border border-emerald-500/20">رایگان</span>
                                @elseif($video->is_package_only)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/15 px-2 py-0.5 text-xs font-medium text-amber-400 border border-amber-500/20">فقط پکیج</span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-500/15 px-2 py-0.5 text-xs font-medium text-red-400 border border-red-500/20">پولی</span>
                                @endif
                                @if($video->packages->isNotEmpty())
                                    <div class="mt-1.5 space-y-1">
                                        @foreach($video->packages as $pkg)
                                            <span class="inline-flex items-center gap-1 rounded bg-amber-500/10 px-1.5 py-0.5 text-[10px] font-medium text-amber-400/90">
                                                <svg class="h-3 w-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                                {{ $pkg->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="mt-1.5">
                                        <span class="inline-flex items-center gap-1 rounded bg-gray-600/40 px-1.5 py-0.5 text-[10px] font-medium text-gray-500">
                                            <svg class="h-3 w-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            بدون پکیج
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="js-actions px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.videos.edit', $video) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-300 hover:bg-gray-700/50 transition">ویرایش</a>
                                    <form action="{{ route('admin.videos.togglePublished', $video) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium {{ $video->publication_status === 'published' ? 'text-yellow-400 hover:bg-yellow-500/10' : 'text-emerald-400 hover:bg-emerald-500/10' }} transition">
                                            {{ $video->publication_status === 'published' ? 'عدم انتشار' : 'انتشار' }}
                                        </button>
                                    </form>
                                    @if($video->processing_status === 'failed')
                                        <form action="{{ route('admin.videos.retryProcessing', $video) }}" method="POST" class="inline js-retry-form">
                                            @csrf
                                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-orange-400 hover:bg-orange-500/10 transition">تلاش مجدد پردازش</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" x-data @submit.prevent="if(confirm('آیا از حذف این ویدیو مطمئن هستید؟')) $el.submit()">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-400 hover:bg-red-500/10 transition">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-sm text-gray-400">هیچ ویدیویی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($videos, 'links'))
            <div class="border-t border-gray-700 px-6 py-3">
                {{ $videos->links() }}
            </div>
        @endif
    </div>
</div>
@push('scripts')
<script>
function videoStatusPoller() {
    return {
        pollingTimer: null,
        pageHidden: false,
        init() {
            this.scheduleNextPoll();
            document.addEventListener('visibilitychange', () => {
                this.pageHidden = document.hidden;
                if (this.pageHidden) {
                    if (this.pollingTimer) {
                        clearTimeout(this.pollingTimer);
                        this.pollingTimer = null;
                    }
                } else {
                    this.scheduleNextPoll();
                }
            });
        },
        scheduleNextPoll() {
            if (this.pollingTimer) return;
            const activeIds = this.getActiveVideoIds();
            if (activeIds.length === 0) return;
            this.pollingTimer = setTimeout(() => this.poll(), 1000);
        },
        getActiveVideoIds() {
            const ids = [];
            document.querySelectorAll('[data-video-id]').forEach(row => {
                const badge = row.querySelector('.js-processing-status');
                if (badge) {
                    const status = badge.dataset.status;
                    if (status === 'pending' || status === 'processing') {
                        ids.push(row.dataset.videoId);
                    }
                }
            });
            return ids;
        },
        async poll() {
            this.pollingTimer = null;
            if (this.pageHidden) return;
            const activeIds = this.getActiveVideoIds();
            if (activeIds.length === 0) return;
            try {
                const params = new URLSearchParams();
                activeIds.forEach(id => params.append('video_ids[]', id));
                const res = await fetch('{{ route("admin.videos.processingStatus") }}?' + params.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) { this.scheduleNextPoll(); return; }
                const data = await res.json();
                if (!data.videos) { this.scheduleNextPoll(); return; }
                data.videos.forEach(v => {
                    const row = document.querySelector('[data-video-id="' + v.id + '"]');
                    if (!row) return;
                    this.updateRow(row, v);
                });
            } catch (e) {}
            this.scheduleNextPoll();
        },
        updateRow(row, video) {
            const badge = row.querySelector('.js-processing-status');
            if (!badge) return;
            if (badge.dataset.status === video.processing_status) return;
            badge.dataset.status = video.processing_status;
            const labels = {
                pending: '\u062f\u0631 \u0627\u0646\u062a\u0638\u0627\u0631',
                processing: '\u062f\u0631 \u062d\u0627\u0644 \u067e\u0631\u062f\u0627\u0632\u0634',
                completed: '\u062a\u06a9\u0645\u06cc\u0644 \u0634\u062f\u0647',
                failed: '\u062e\u0637\u0627',
            };
            const classes = {
                pending: 'bg-gray-600 text-gray-300',
                processing: 'bg-blue-500/20 text-blue-400',
                completed: 'bg-emerald-500/20 text-emerald-400',
                failed: 'bg-red-500/20 text-red-400',
            };
            badge.className = 'js-processing-status inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ' + (classes[video.processing_status] || 'bg-gray-600 text-gray-300');
            badge.textContent = labels[video.processing_status] || '\u0646\u0627\u0645\u0634\u062e\u0635';
            const cover = row.querySelector('.js-cover');
            if (cover && video.cover_url) {
                const img = cover.querySelector('img');
                const placeholder = cover.querySelector('.js-cover-placeholder');
                if (img) {
                    img.src = video.cover_url;
                } else if (placeholder) {
                    placeholder.style.display = 'none';
                    const newImg = document.createElement('img');
                    newImg.src = video.cover_url;
                    newImg.className = 'h-full w-full object-cover';
                    newImg.alt = '';
                    cover.appendChild(newImg);
                }
            }
            const actions = row.querySelector('.js-actions');
            if (actions) {
                const retry = actions.querySelector('.js-retry-form');
                if (retry) {
                    retry.style.display = (video.processing_status === 'failed') ? '' : 'none';
                }
            }
        }
    };
}
</script>
@endpush
@endsection
