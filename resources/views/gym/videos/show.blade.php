@extends('layouts.member')

@section('title', ($video->title ?? 'ویدیو') . ' - ویدیوهای باشگاه')

@section('meta')
    <meta name="description" content="{{ $video->description ?? 'توضیحات ویدیوی آموزشی رایگان' }}">
    @if(isset($video))
        <meta property="og:title" content="{{ $video->title }}">
        <meta property="og:image" content="{{ $video->thumbnail_url }}">
    @endif
@endsection

@section('content')

<section class="pt-8 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 mb-8 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-red-400 transition-colors">خانه</a>
            <svg class="w-4 h-4 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('videos.index') }}" class="text-gray-500 hover:text-red-400 transition-colors">ویدیوها</a>
            <svg class="w-4 h-4 text-gray-600 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-white font-medium">{{ $video->title ?? 'ویدیو' }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Video Thumbnail / Player --}}
                <div class="aspect-video rounded-3xl overflow-hidden bg-black shadow-2xl relative group">
                    @if($playback['mode'] === 'locked')
                        <div class="absolute inset-0">
                            <img src="{{ $video->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $video->title ?? 'ویدیو' }}" class="w-full h-full object-cover opacity-30 blur-sm">
                            <div class="absolute inset-0 bg-black/70 flex items-center justify-center">
                                <div class="text-center px-8">
                                    <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-5 border border-red-500/20">
                                        <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-white mb-2">{{ $playback['message'] ?? 'برای تماشا باید اشتراک پکیج مربوطه را داشته باشید' }}</h3>
                                    <p class="text-gray-400 text-sm mb-6">از طریق خرید اشتراک پکیج می‌توانید به این ویدیو دسترسی پیدا کنید.</p>
                                    @if($video->packages->isNotEmpty())
                                        <a href="{{ route('packages.show', $video->packages->first()->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-l from-red-500 to-red-600 text-white font-bold hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-600/20">
                                            خرید اشتراک
                                            <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @elseif(in_array($playback['mode'], ['processing', 'failed']))
                        <div class="absolute inset-0 flex items-center justify-center bg-black">
                            <div class="text-center px-8">
                                @if($playback['mode'] === 'processing')
                                    <svg class="w-16 h-16 mx-auto mb-4 text-amber-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-lg font-medium text-white">در حال پردازش</p>
                                @else
                                    <svg class="w-16 h-16 mx-auto mb-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                    <p class="text-lg font-medium text-white">{{ $playback['message'] ?? 'پردازش ویدیو با خطا مواجه شد' }}</p>
                                @endif
                                <p class="text-sm text-gray-400 mt-1">{{ $playback['message'] ?? '' }}</p>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('member.videos.play', $video->slug) }}" class="absolute inset-0 block">
                            <img src="{{ $video->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $video->title ?? 'ویدیو' }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center group-hover:bg-black/50 transition-all">
                                <div class="w-20 h-20 rounded-full bg-red-600/90 flex items-center justify-center hover:bg-red-500 transition-all shadow-2xl shadow-red-600/30 hover:scale-110 duration-300">
                                    <svg class="w-8 h-8 text-white mr-[-3px]" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                        </a>
                    @endif
                </div>

                {{-- Video Info --}}
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @foreach($video->categories as $cat)
                            <a href="{{ route('videos.index', ['category' => $cat->slug]) }}" class="px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 text-xs font-medium hover:bg-red-500/20 transition-colors border border-red-500/20">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                        <span class="px-3 py-1.5 rounded-lg text-xs font-bold border
                            {{ ($video->difficulty ?? 'beginner') === 'beginner' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : (($video->difficulty ?? '') === 'intermediate' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20') }}">
                            {{ ($video->difficulty ?? 'beginner') === 'beginner' ? 'مبتدی' : (($video->difficulty ?? '') === 'intermediate' ? 'متوسط' : 'پیشرفته') }}
                        </span>
                        @if($video->formatted_duration)
                        <span class="px-3 py-1.5 rounded-lg bg-white/5 text-gray-400 text-xs font-medium border border-white/5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $video->formatted_duration }}
                        </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white mb-4">{{ $video->title ?? 'عنوان ویدیو' }}</h1>

                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            {{ number_format($video->watchHistories()->count()) }} بازدیدها
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ jdate(strtotime($video->created_at ?? now())) ?? '۱۴۰۳/۰۱/۰۱' }}
                        </span>
                    </div>
                </div>

                {{-- Description --}}
                <div class="bg-[#181b22] rounded-3xl border border-white/5 p-8">
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        توضیحات ویدیو
                    </h2>
                    <div class="prose prose-invert prose-lg max-w-none text-gray-300 leading-relaxed prose-headings:text-white prose-strong:text-white prose-a:text-red-400">
                        {!! $video->description ?? '<p>در این ویدیوی آموزشی به بررسی تمرینات و تکنیک‌های مهم بدنسازی پرداخته می‌شود. این ویدیو برای تمامی سطوح مناسب بوده و شامل توضیحات کامل و عملی می‌باشد.</p>' !!}
                    </div>
                </div>

                {{-- Tags --}}
                @if(isset($video->tags) && count($video->tags) > 0)
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-medium text-gray-400">برچسب‌ها:</span>
                    @foreach($video->tags as $tag)
                        <a href="{{ route('videos.index', ['tag' => $tag->slug ?? $tag->id]) }}" class="px-3 py-1.5 rounded-full bg-white/5 text-gray-400 text-xs font-medium border border-white/5 hover:bg-red-500/10 hover:text-red-400 hover:border-red-500/20 transition-colors">
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </div>
                @endif

                {{-- Share --}}
                <div class="flex items-center gap-4 pt-4 border-t border-white/5">
                    <button onclick="copyShareLink()" class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/5 text-gray-400 text-sm font-medium hover:bg-red-500/10 hover:text-red-400 border border-white/5 hover:border-red-500/20 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        اشتراک‌گذاری
                    </button>
                </div>

                @push('scripts')
                <script>
                function copyShareLink() {
                    const url = window.location.href;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(url).then(() => {
                            if (typeof showToast === 'function') showToast('لینک کپی شد.', 'success');
                        }).catch(() => {
                            fallbackCopy(url);
                        });
                    } else {
                        fallbackCopy(url);
                    }
                }
                function fallbackCopy(text) {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); if (typeof showToast === 'function') showToast('لینک کپی شد.', 'success'); } catch (e) {}
                    document.body.removeChild(ta);
                }
                </script>
                @endpush

                {{-- Comments Section --}}
                <div x-data="videoComments()" class="bg-[#181b22] rounded-3xl border border-white/5 p-8">
                    <h2 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        دیدگاه‌ها
                        <span class="text-xs font-normal px-2.5 py-0.5 rounded-full bg-white/10 text-gray-400">{{ $commentsCount }}</span>
                    </h2>

                    @if(!$video->comments_enabled)
                        <div class="text-center py-8">
                            <svg class="w-10 h-10 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            <p class="text-gray-500 text-sm">نظرات برای این ویدیو غیرفعال است.</p>
                        </div>
                    @else
                        @auth
                        <div class="mb-8">
                            <div class="flex gap-3">
                                @if(auth()->user()->profile_photo_url)
                                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->displayName }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                @else
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                    {{ mb_substr(auth()->user()->displayName, 0, 1) }}
                                </div>
                                @endif
                                <div class="flex-1">
                                    <textarea x-model="newComment" @keydown.enter.meta="submit()" @keydown.enter.ctrl="submit()" rows="3" placeholder="نظر خود را بنویسید..." class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-red-500/50 resize-none"></textarea>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-500">Ctrl+Enter برای ارسال</span>
                                        <button @click="submit()" :disabled="!newComment.trim() || submitting" class="px-5 py-2 rounded-xl bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            <span x-show="!submitting">ارسال</span>
                                            <span x-show="submitting" x-cloak>در حال ارسال...</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="mb-8 text-center py-4 rounded-xl bg-white/5 border border-white/10">
                            <p class="text-gray-400 text-sm">برای ثبت نظر باید <a href="{{ route('login') }}" class="text-red-400 hover:text-red-300 font-medium">وارد شوید</a>.</p>
                        </div>
                        @endauth

                        <div class="space-y-4">
                            <template x-for="comment in comments" :key="comment.id">
                                    <div class="flex gap-3 pt-4 border-t border-white/5 first:border-0 first:pt-0">
                                        <template x-if="comment.user?.profile_photo_url">
                                            <img :src="comment.user.profile_photo_url" :alt="comment.user.display_name" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                        </template>
                                        <template x-if="!comment.user?.profile_photo_url">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
                                             :class="['bg-gradient-to-br from-red-500 to-red-600', 'from-blue-500 to-blue-600', 'from-emerald-500 to-emerald-600', 'from-purple-500 to-purple-600', 'from-amber-500 to-amber-600'][comment.user_id % 5]">
                                            <span x-text="(comment.user?.display_name || '?').charAt(0)"></span>
                                        </div>
                                        </template>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-sm font-medium text-white" x-text="comment.user?.display_name || 'کاربر'"></span>
                                                <span class="text-xs text-gray-500" x-text="timeAgo(comment.created_at)"></span>
                                            </div>
                                        <p class="text-sm text-gray-300 leading-relaxed" x-text="comment.body"></p>
                                    </div>
                                    <div x-show="isAdmin" class="relative flex-shrink-0">
                                        <button @click="activeMenu = activeMenu === comment.id ? null : comment.id" class="p-1 rounded-lg hover:bg-white/10 text-gray-500 hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                                        </button>
                                        <div x-show="activeMenu === comment.id" x-cloak @click.outside="activeMenu = null" class="absolute left-0 mt-1 w-32 bg-gray-800 rounded-xl shadow-xl border border-white/10 py-1 z-20">
                                            <button @click="deleteComment(comment.id)" class="w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">حذف نظر</button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div x-show="nextPageUrl && !loadingMore" class="text-center mt-6">
                            <button @click="loadMore()" class="px-6 py-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-400 text-sm font-medium hover:bg-white/10 hover:text-white transition-all">
                                بارگذاری نظرات بیشتر
                            </button>
                        </div>
                        <div x-show="loadingMore" x-cloak class="text-center mt-6">
                            <span class="text-sm text-gray-500">در حال بارگذاری...</span>
                        </div>
                        <div x-show="comments.length === 0 && !loading" x-cloak class="text-center py-8">
                            <svg class="w-10 h-10 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <p class="text-gray-500 text-sm">هنوز نظری ثبت نشده است.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-28 space-y-6">

                    {{-- Instructor Card --}}
                    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-5">
                        <h3 class="font-bold text-white text-sm mb-4">مربی</h3>
                        <div class="flex items-center gap-3">
                            @php $uploader = $video->uploader; @endphp
                            @if($uploader && $uploader->profile_photo_url)
                                <img src="{{ $uploader->profile_photo_url }}" alt="{{ $uploader->displayName }}" class="w-12 h-12 rounded-full object-cover shadow-lg shadow-red-600/20">
                            @else
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-red-600/20">
                                    {{ mb_substr($video->trainer_display_name ?? 'مربی', 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-white text-sm">{{ $video->trainer_display_name ?? 'نام مربی' }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Package Episodes --}}
                    @if($packageEpisodes->isNotEmpty())
                    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-5">
                        <h3 class="font-bold text-white text-sm mb-4">قسمت‌های این مجموعه</h3>
                        <div class="space-y-4">
                            @foreach($packageEpisodes as $related)
                                <a href="{{ route('videos.show', $related->slug ?? $related->id) }}" class="flex items-center gap-3 group">
                                    <div class="w-20 h-14 rounded-lg overflow-hidden bg-white/5 flex-shrink-0 relative border border-white/5">
                                        <img src="{{ $related->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                        @if($related->formatted_duration)
                                        <span class="absolute bottom-0.5 left-0.5 px-1.5 py-0.5 rounded bg-black/75 text-white text-[10px]">{{ $related->formatted_duration }}</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        @php $epNum = $related->packages->first()?->pivot?->episode_number; @endphp
                                        @if($epNum)
                                            <span class="text-[10px] font-bold text-gray-500">قسمت {{ $epNum }}</span>
                                        @endif
                                        <h4 class="text-sm font-medium text-gray-300 group-hover:text-red-400 transition-colors line-clamp-2">{{ $related->title }}</h4>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Related Videos --}}
                    @if($relatedVideos->isNotEmpty())
                    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-5">
                        <h3 class="font-bold text-white text-sm mb-4">ویدیوهای مرتبط</h3>
                        <div class="space-y-4">
                            @foreach($relatedVideos as $related)
                                <a href="{{ route('videos.show', $related->slug ?? $related->id) }}" class="flex items-center gap-3 group">
                                    <div class="w-20 h-14 rounded-lg overflow-hidden bg-white/5 flex-shrink-0 relative border border-white/5">
                                        <img src="{{ $related->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/30">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                        @if($related->formatted_duration)
                                        <span class="absolute bottom-0.5 left-0.5 px-1.5 py-0.5 rounded bg-black/75 text-white text-[10px]">{{ $related->formatted_duration }}</span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-300 group-hover:text-red-400 transition-colors line-clamp-2">{{ $related->title }}</h4>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function videoComments() {
    return {
        comments: @json($comments->items()),
        newComment: '',
        submitting: false,
        loadingMore: false,
        loading: false,
        activeMenu: null,
        nextPageUrl: @json($comments->nextPageUrl()),
        isAdmin: {{ auth()->check() && auth()->user()->isAdmin() ? 'true' : 'false' }},
        videoId: {{ $video->id }},

        async submit() {
            if (!this.newComment.trim() || this.submitting) return;
            this.submitting = true;
            try {
                const res = await fetch(`{{ route('videos.comments.store', $video->id) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ body: this.newComment }),
                });
                const data = await res.json();
                if (data.success) {
                    this.comments.unshift(data.comment);
                    this.newComment = '';
                    if (typeof showToast === 'function') showToast('نظر شما ثبت شد.', 'success');
                } else {
                    if (typeof showToast === 'function') showToast(data.message || 'خطا در ثبت نظر.', 'error');
                }
            } catch (e) {
                if (typeof showToast === 'function') showToast('خطا در ثبت نظر.', 'error');
            }
            this.submitting = false;
        },

        async deleteComment(id) {
            if (!confirm('آیا از حذف این نظر مطمئن هستید؟')) return;
            try {
                const res = await fetch(`{{ route('videos.comments.destroy', [$video->id, '__ID__']) }}`.replace('__ID__', id), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                if (data.success) {
                    this.comments = this.comments.filter(c => c.id !== id);
                    this.activeMenu = null;
                    if (typeof showToast === 'function') showToast('نظر حذف شد.', 'success');
                }
            } catch (e) {
                if (typeof showToast === 'function') showToast('خطا در حذف نظر.', 'error');
            }
        },

        async loadMore() {
            if (!this.nextPageUrl || this.loadingMore) return;
            this.loadingMore = true;
            try {
                const res = await fetch(this.nextPageUrl, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (data.success && data.comments?.data) {
                    this.comments.push(...data.comments.data);
                    this.nextPageUrl = data.comments.next_page_url;
                }
            } catch (e) {}
            this.loadingMore = false;
        },

        timeAgo(date) {
            if (!date) return '';
            const now = new Date();
            const d = new Date(date);
            const diff = Math.floor((now - d) / 1000);
            if (diff < 60) return 'همین الان';
            if (diff < 3600) return Math.floor(diff / 60) + ' دقیقه پیش';
            if (diff < 86400) return Math.floor(diff / 3600) + ' ساعت پیش';
            if (diff < 2592000) return Math.floor(diff / 86400) + ' روز پیش';
            return d.toLocaleDateString('fa-IR');
        },
    };
}
</script>
@endpush

@endsection
