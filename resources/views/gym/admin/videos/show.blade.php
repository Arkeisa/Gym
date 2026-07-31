@extends('gym.layouts.admin')

@section('title', 'مشاهده ویدیو: ' . $video->title)

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.videos.index') }}" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700/50 hover:text-gray-300 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-white">مشاهده ویدیو</h1>
    </div>

    {{-- Video Info --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700 px-6 py-4">
            <h2 class="text-lg font-semibold text-white">اطلاعات ویدیو</h2>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <span class="text-sm text-gray-400">عنوان:</span>
                <span class="text-sm text-white font-medium mr-2">{{ $video->title }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-400">نامک:</span>
                <span class="text-sm text-white font-mono mr-2">{{ $video->slug }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-400">وضعیت انتشار:</span>
                <span class="mr-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    {{ $video->publication_status === 'published' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-yellow-500/10 text-yellow-400' }}">
                    {{ $video->publication_status === 'published' ? 'منتشر شده' : 'پیش‌نویس' }}
                </span>
            </div>
            <div>
                <span class="text-sm text-gray-400">وضعیت پردازش:</span>
                <span class="mr-2 text-sm text-white">{{ $video->processing_status }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-400">نوع دسترسی:</span>
                @if($video->is_free)
                    <span class="mr-2 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-emerald-500/20 text-emerald-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        رایگان
                    </span>
                @else
                    <span class="mr-2 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-amber-500/20 text-amber-400">پولی</span>
                @endif
            </div>
            @if($video->formatted_duration)
            <div>
                <span class="text-sm text-gray-400">مدت زمان:</span>
                <span class="mr-2 text-sm text-white">{{ $video->formatted_duration }}</span>
            </div>
            @endif
            @if($video->short_description)
            <div>
                <span class="text-sm text-gray-400">توضیح کوتاه:</span>
                <p class="mt-1 text-sm text-gray-300">{{ $video->short_description }}</p>
            </div>
            @endif
            @if($video->description)
            <div>
                <span class="text-sm text-gray-400">توضیحات:</span>
                <div class="mt-1 text-sm text-gray-300 prose prose-invert prose-sm max-w-none">{!! $video->description !!}</div>
            </div>
            @endif
            <div>
                <span class="text-sm text-gray-400">تاریخ ایجاد:</span>
                <span class="mr-2 text-sm text-white">{{ jdate(strtotime($video->created_at)) }}</span>
            </div>
        </div>
    </div>

    {{-- File Info --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700 px-6 py-4">
            <h2 class="text-lg font-semibold text-white">فایل‌ها</h2>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <span class="text-sm text-gray-400">تصویر بندانگشتی:</span>
                @if($video->thumbnail_path)
                    <div class="mt-2 w-32 h-20 rounded-lg overflow-hidden bg-gray-900">
                        <img src="{{ asset('uploads/' . $video->thumbnail_path) }}" alt="" class="w-full h-full object-cover">
                    </div>
                @else
                    <span class="mr-2 text-sm text-gray-500">ندارد</span>
                @endif
            </div>
            <div>
                <span class="text-sm text-gray-400">فایل ویدیو:</span>
                <span class="mr-2 text-sm text-white font-mono">{{ $video->source_video_path ?: 'ندارد' }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-400">HLS Master:</span>
                <span class="mr-2 text-sm text-white font-mono">{{ $video->hls_master_path ?: 'ندارد' }}</span>
            </div>
        </div>
    </div>

    {{-- Categories + Packages --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">دسته‌بندی‌ها</h2>
            </div>
            <div class="p-6">
                @forelse($video->categories as $category)
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-red-500/10 text-red-400 text-xs font-medium mr-2 mb-2">{{ $category->name }}</span>
                @empty
                    <p class="text-sm text-gray-500">بدون دسته‌بندی</p>
                @endforelse
            </div>
        </div>
        <div class="rounded-xl bg-gray-800 border border-gray-700">
            <div class="border-b border-gray-700 px-6 py-4">
                <h2 class="text-lg font-semibold text-white">پکیج‌ها</h2>
            </div>
            <div class="p-6">
                @forelse($video->packages as $package)
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-white/5 text-gray-300 text-xs font-medium mr-2 mb-2">{{ $package->name }}</span>
                @empty
                    <p class="text-sm text-gray-500">بدون پکیج</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Settings --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <div class="border-b border-gray-700 px-6 py-4">
            <h2 class="text-lg font-semibold text-white">تنظیمات</h2>
        </div>
        <div class="p-6 space-y-4">
        </div>
    </div>

    {{-- Comments Moderation --}}
    <div class="rounded-xl bg-gray-800 border border-gray-700" x-data="commentModeration()">
        <div class="border-b border-gray-700 px-6 py-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-white">مدیریت نظرات</h2>
            <label class="relative inline-flex cursor-pointer items-center">
                <input type="checkbox" :checked="commentsEnabled" @change="toggleComments()" class="peer sr-only">
                <div class="h-6 w-11 rounded-full bg-gray-600 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-red-600 peer-checked:after:translate-x-full"></div>
            </label>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-400 mb-4">
                <span x-show="commentsEnabled">نظرات فعال هستند. کاربران می‌توانند نظر ثبت کنند.</span>
                <span x-show="!commentsEnabled">نظرات غیرفعال هستند. کاربران قادر به ثبت نظر نیستند.</span>
            </p>

            <div class="space-y-3">
                @forelse($video->comments()->with('user')->latest()->get() as $comment)
                    <div class="flex items-start gap-3 p-3 rounded-lg bg-gray-900 border border-gray-700" id="comment-{{ $comment->id }}">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ mb_substr($comment->user->name ?? '?', 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-medium text-white">{{ $comment->user->name ?? 'کاربر' }}</span>
                                <span class="text-xs text-gray-500">{{ jdate(strtotime($comment->created_at)) }}</span>
                            </div>
                            <p class="text-sm text-gray-300">{{ $comment->body }}</p>
                        </div>
                        <button onclick="deleteComment({{ $comment->id }})" class="p-1.5 rounded-lg hover:bg-red-500/10 text-gray-500 hover:text-red-400 transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-4">هنوز نظری ثبت نشده است.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function commentModeration() {
    return {
        commentsEnabled: {{ $video->comments_enabled ? 'true' : 'false' }},
        async toggleComments() {
            this.commentsEnabled = !this.commentsEnabled;
            try {
                const res = await fetch('{{ route('admin.videos.comments.toggle', $video->id) }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ comments_enabled: this.commentsEnabled }),
                });
                const data = await res.json();
                if (data.success) {
                    this.commentsEnabled = data.comments_enabled;
                    if (typeof showToast === 'function') showToast(data.message, 'success');
                } else {
                    this.commentsEnabled = !this.commentsEnabled;
                    if (typeof showToast === 'function') showToast(data.message || 'خطا', 'error');
                }
            } catch (e) {
                this.commentsEnabled = !this.commentsEnabled;
                if (typeof showToast === 'function') showToast('خطا در تغییر وضعیت نظرات.', 'error');
            }
        },
    };
}

async function deleteComment(id) {
    if (!confirm('آیا از حذف این نظر مطمئن هستید؟')) return;
    try {
        const url = `/member/videos/{{ $video->id }}/comments/${id}`;
        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        });
        const data = await res.json();
        if (data.success) {
            const el = document.getElementById('comment-' + id);
            if (el) el.remove();
            if (typeof showToast === 'function') showToast('نظر حذف شد.', 'success');
        }
    } catch (e) {
        if (typeof showToast === 'function') showToast('خطا در حذف نظر.', 'error');
    }
}
</script>
@endsection
