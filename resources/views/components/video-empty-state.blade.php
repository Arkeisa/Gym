@props(['hasFilters' => false, 'totalPublished' => 0])

<div class="col-span-full flex flex-col items-center justify-center py-16 px-6 text-center" role="status">
    <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center mb-6 border border-white/5">
        <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>

    @if($totalPublished > 0 && $hasFilters)
        <h3 class="text-lg font-bold text-white mb-2">ویدیویی با این فیلترها پیدا نشد</h3>
        <p class="text-sm text-gray-400 mb-6 max-w-sm leading-relaxed">
            فیلترها را تغییر دهید یا همه فیلترها را پاک کنید تا نتایج بیشتری ببینید.
        </p>
        <a href="{{ route('videos.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-red-500/10 text-red-400 text-sm font-bold hover:bg-red-500/20 transition-colors border border-red-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            پاک کردن فیلترها
        </a>
    @else
        <h3 class="text-lg font-bold text-white mb-2">هنوز ویدیویی منتشر نشده است</h3>
        <p class="text-sm text-gray-400 max-w-sm leading-relaxed">
            به زودی ویدیوهای آموزشی جدیدی اضافه خواهد شد.
        </p>
    @endif
</div>
