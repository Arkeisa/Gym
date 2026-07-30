@extends('layouts.member')

@section('title', ($video->title ?? 'پخش ویدیو') . ' - ویدیوهای باشگاه')

@section('meta')
    <meta name="description" content="{{ $video->description ?? 'توضیحات ویدیوی آموزشی' }}">
@endsection

@section('styles')
<style>
    .player-container video::-webkit-media-controls-panel { background: linear-gradient(transparent, rgba(0,0,0,0.7)); }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection

@section('content')

<section class="pt-16 min-h-screen bg-gray-950"
         x-data="videoPlayer()"
         x-init="init()">

    <div class="max-w-[1600px] mx-auto">
        <div class="flex flex-col xl:flex-row">

            {{-- Video Player + Info + Comments --}}
            <div class="flex-1 min-w-0">
                {{-- Top Bar --}}
                <div class="flex items-center justify-between px-4 py-3 bg-gray-900">
                    <a href="{{ route('videos.show', $video->slug ?? $video->id ?? '#') }}" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors text-sm">
                        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        بازگشت
                    </a>
                    <span class="text-gray-400 text-sm">{{ $video->title ?? 'عنوان ویدیو' }}</span>
                </div>

                {{-- Player --}}
                <div class="relative bg-black aspect-video max-h-[75vh] mx-auto player-container"
                     tabindex="0">

                    @php $mode = $playback['mode'] ?? 'unavailable'; @endphp

                    @if(in_array($mode, ['full_hls', 'full_progressive']))
                        <video x-ref="videoPlayer"
                               class="w-full h-full"
                               poster="{{ $video->thumbnail_url ?? '/images/video-placeholder.svg' }}"
                               preload="metadata"
                               @loadedmetadata="duration = $refs.videoPlayer.duration; seekToResume()"
                               @timeupdate="updateProgress()"
                               @ended="onEnded()"
                               @@error="onError()"
                               @canplay="onCanPlay()"
                               @click="togglePlay()"
                               playsinline>
                            @if($mode === 'full_hls')
                                <source src="{{ route('media.stream', $video) }}" type="video/mp4">
                            @else
                                <source src="{{ route('media.stream', $video) }}" type="video/mp4">
                            @endif
                            ویدیو پشتیبانی نمی‌شود یا فرمت نامعتبر است.
                        </video>

                        {{-- Error overlay --}}
                        <div x-show="playerError" x-cloak class="absolute inset-0 bg-gray-900 flex items-center justify-center z-20">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-5">
                                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-2">خطا در پخش ویدیو</h3>
                                <p class="text-gray-400 text-sm mb-6">متأسفانه امکان پخش این ویدیو وجود ندارد. لطفاً بعداً تلاش کنید.</p>
                                <a href="{{ route('videos.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/10 text-white font-bold hover:bg-white/20 transition-all">
                                    بازگشت به ویدیوها
                                </a>
                            </div>
                        </div>

                        {{-- Custom Controls --}}
                        <div x-show="!playerError"
                             class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent px-4 pb-4 pt-16 transition-opacity"
                             :class="controlsVisible ? 'opacity-100' : 'opacity-0'"
                             @mouseenter="controlsVisible = true">

                            {{-- Progress Bar --}}
                            <div class="relative w-full h-1.5 bg-white/20 rounded-full mb-4 cursor-pointer group"
                                 @click="seek($event)">
                                <div class="absolute inset-y-0 right-0 bg-red-500 rounded-full transition-all"
                                     :style="'width: ' + progress + '%'">
                                </div>
                                <div class="absolute top-1/2 -translate-y-1/2 w-3.5 h-3.5 bg-red-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity shadow-lg"
                                     :style="'right: calc(' + progress + '% - 7px)'">
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    {{-- Play/Pause --}}
                                    <button @click="togglePlay()" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
                                        <svg x-show="!playing" class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        <svg x-show="playing" x-cloak class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>
                                    </button>

                                    {{-- Skip Backward --}}
                                    <button @click="skip(-10)" class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors">
                                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.333 4zM4.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0011 16V8a1 1 0 00-1.6-.8l-5.334 4z"/></svg>
                                    </button>

                                    {{-- Skip Forward --}}
                                    <button @click="skip(10)" class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors">
                                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.933 12.8a1 1 0 000-1.6L6.6 7.2A1 1 0 005 8v8a1 1 0 001.6.8l5.333-4zM19.933 12.8a1 1 0 000-1.6l-5.333-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.333-4z"/></svg>
                                    </button>

                                    {{-- Time --}}
                                    <div class="text-sm text-gray-300 font-mono mr-2">
                                        <span x-text="formatTime(currentTime)">?:??</span>
                                        <span class="text-gray-500 mx-1">/</span>
                                        <span x-text="formatTime(duration)">?:??</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    {{-- Volume --}}
                                    <div class="flex items-center gap-2 group/volume" x-data="{ volumeOpen: false }">
                                        <button @click="toggleMute()" class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors">
                                            <svg x-show="volume > 0" class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                            <svg x-show="volume === 0" x-cloak class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" clip-rule="evenodd"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                        </button>
                                        <input type="range" min="0" max="1" step="0.05" x-model="volume" @input="updateVolume()" class="w-20 h-1 bg-white/20 rounded-full appearance-none cursor-pointer accent-red-500 opacity-0 group-hover/volume:opacity-100 transition-opacity">
                                    </div>

                                    {{-- Speed --}}
                                    <div x-data="{ showSpeed: false }" class="relative">
                                        <button @click="showSpeed = !showSpeed" class="px-2 py-1 rounded bg-white/10 text-gray-300 text-xs font-medium hover:bg-white/20 transition-colors">
                                            <span x-text="playbackSpeed + 'x'">1x</span>
                                        </button>
                                        <div x-show="showSpeed" x-cloak x-transition @click.outside="showSpeed = false" class="absolute bottom-full mb-2 left-0 bg-gray-800 rounded-xl py-2 shadow-xl min-w-[80px]">
                                            @foreach([0.5, 0.75, 1, 1.25, 1.5, 2] as $speed)
                                                <button @click="setSpeed({{ $speed }}); showSpeed = false" class="block w-full text-right px-4 py-1.5 text-sm hover:bg-white/10 transition-colors"
                                                        :class="playbackSpeed === {{ $speed }} ? 'text-red-400' : 'text-gray-300'">
                                                    {{ $speed }}x
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- Fullscreen --}}
                                    <button @click="toggleFullscreen()" class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors">
                                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    @elseif($mode === 'processing')
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <svg class="w-16 h-16 mx-auto mb-4 text-amber-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h3 class="text-xl font-bold text-white mb-2">ویدیو در حال پردازش است</h3>
                                <p class="text-gray-400 text-sm">پس از اتمام پردازش، ویدیو قابل پخش خواهد بود.</p>
                            </div>
                        </div>

                    @elseif($mode === 'failed')
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-5">
                                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-2">پردازش ویدیو با خطا مواجه شد</h3>
                                <p class="text-gray-400 text-sm mb-6">{{ $playback['message'] ?? 'لطفاً با مدیر سیستم تماس بگیرید.' }}</p>
                                <a href="{{ route('videos.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/10 text-white font-bold hover:bg-white/20 transition-all">
                                    بازگشت به ویدیوها
                                </a>
                            </div>
                        </div>

                    @elseif($mode === 'unavailable')
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center mx-auto mb-5">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-2">فایل ویدیو در دسترس نیست</h3>
                                <p class="text-gray-400 text-sm mb-6">{{ $playback['message'] ?? 'این ویدیو در حال حاضر در دسترس نیست.' }}</p>
                                <a href="{{ route('videos.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/10 text-white font-bold hover:bg-white/20 transition-all">
                                    بازگشت به ویدیوها
                                </a>
                            </div>
                        </div>

                    @else
                        {{-- Locked --}}
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-5">
                                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-2">{{ $playback['message'] ?? 'برای تماشا باید اشتراک پکیج مربوطه را داشته باشید' }}</h3>
                                <p class="text-gray-400 text-sm mb-6">از طریق خرید اشتراک پکیج می‌توانید به این ویدیو دسترسی پیدا کنید.</p>
                                @if($video->packages->isNotEmpty())
                                    <a href="{{ route('packages.show', $video->packages->first()->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-l from-red-500 to-red-600 text-white font-bold hover:from-red-600 hover:to-red-700 transition-all shadow-lg">
                                        خرید اشتراک
                                        <svg class="w-5 h-5 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Video Info Below Player --}}
                <div class="bg-gray-900 px-4 sm:px-8 py-6">
                    <div class="max-w-4xl">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            @foreach($video->categories as $cat)
                                <a href="{{ route('videos.index', ['category' => $cat->slug]) }}" class="px-3 py-1 rounded-lg bg-red-500/10 text-red-400 text-xs font-medium hover:bg-red-500/20 transition-colors">{{ $cat->name }}</a>
                            @endforeach
                            <span class="px-3 py-1 rounded-lg text-xs font-bold
                                {{ ($video->difficulty ?? 'beginner') === 'beginner' ? 'bg-emerald-500/10 text-emerald-400' : (($video->difficulty ?? '') === 'intermediate' ? 'bg-red-500/10 text-red-400' : 'bg-red-500/10 text-red-400') }}">
                                {{ ($video->difficulty ?? 'beginner') === 'beginner' ? 'مبتدی' : (($video->difficulty ?? '') === 'intermediate' ? 'متوسط' : 'پیشرفته') }}
                            </span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black text-white mb-3">{{ $video->title ?? 'عنوان ویدیو' }}</h1>
                        <p class="text-gray-400 text-sm leading-relaxed">{{ $video->short_description ?? 'توضیحات کوتاه ویدیو اینجاست.' }}</p>

                        {{-- Progress Info --}}
                        @auth
                        <div class="mt-6 flex items-center gap-4">
                            <div class="flex-1">
                                <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                                    <span>پیشرفت شما</span>
                                    <span x-text="progress + '%'">0%</span>
                                </div>
                                <div class="w-full h-2 bg-gray-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-l from-red-500 to-red-500 rounded-full transition-all" :style="'width: ' + progress + '%'"></div>
                                </div>
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>

                {{-- Comments Section --}}
                <div class="bg-gray-900 border-t border-gray-800 px-4 sm:px-8 py-6"
                     x-data="videoComments({{ $video->id }}, {{ $video->comments_enabled ? 'true' : 'false' }})"
                     x-init="init()">

                    {{-- Comments Header --}}
                    <div class="flex items-center gap-3 mb-6">
                        <h3 class="text-white font-bold text-lg flex items-center gap-2">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            دیدگاه‌ها
                        </h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-gray-400 text-xs font-medium" x-text="totalComments">{{ $commentsCount }}</span>
                    </div>

                    {{-- Comments Disabled --}}
                    @if(!($video->comments_enabled ?? true))
                        <div class="bg-gray-800/50 rounded-xl p-6 text-center border border-white/5">
                            <svg class="w-10 h-10 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            <p class="text-gray-500 text-sm">نظرات برای این ویدیو غیرفعال است</p>
                        </div>
                    @else
                        {{-- Comment Form --}}
                        @auth
                        <div class="mb-8">
                            <div class="flex items-start gap-3">
                                @if(auth()->user()->profile_photo_url)
                                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->displayName }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0 shadow-lg shadow-red-600/20">
                                @else
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-lg shadow-red-600/20">
                                    {{ mb_substr(auth()->user()->displayName, 0, 1) }}
                                </div>
                                @endif
                                <div class="flex-1">
                                    <textarea x-model="newComment"
                                              @keydown.enter.meta="submitComment()"
                                              @keydown.enter.ctrl="submitComment()"
                                              placeholder="دیدگاه خود را بنویسید..."
                                              rows="3"
                                              class="w-full bg-gray-800 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-red-500/50 focus:ring-1 focus:ring-red-500/25 transition-colors resize-none"></textarea>
                                    <div class="flex items-center justify-between mt-3">
                                        <span class="text-xs text-gray-600">Enter + Ctrl / Cmd برای ارسال</span>
                                        <button @click="submitComment()"
                                                :disabled="!newComment.trim() || submitting"
                                                :class="(!newComment.trim() || submitting) ? 'opacity-50 cursor-not-allowed' : 'hover:from-red-600 hover:to-red-700'"
                                                class="px-5 py-2 rounded-xl bg-gradient-to-l from-red-500 to-red-600 text-white text-sm font-bold transition-all shadow-lg shadow-red-600/20">
                                            <span x-show="!submitting">ارسال</span>
                                            <span x-show="submitting" x-cloak class="flex items-center gap-2">
                                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                                در حال ارسال...
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="mb-8 bg-gray-800/50 rounded-xl p-4 text-center border border-white/5">
                            <p class="text-gray-400 text-sm">برای ثبت نظر باید <a href="{{ route('login') ?? '#' }}" class="text-red-400 hover:text-red-300 font-bold">وارد شوید</a>.</p>
                        </div>
                        @endauth

                        {{-- Comments List --}}
                        <div class="space-y-4">
                            <template x-if="comments.length === 0 && !loading">
                                <div class="text-center py-8">
                                    <svg class="w-12 h-12 text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    <p class="text-gray-500 text-sm">هنوز نظری ثبت نشده است</p>
                                    <p class="text-gray-600 text-xs mt-1">اولین نفری باشید که نظر می‌دهد</p>
                                </div>
                            </template>

                            <template x-for="comment in comments" :key="comment.id">
                                    <div class="flex items-start gap-3 p-4 rounded-xl bg-gray-800/30 border border-white/5 hover:border-white/10 transition-colors group">
                                        <template x-if="comment.user?.profile_photo_url">
                                            <img :src="comment.user.profile_photo_url" :alt="comment.user.display_name" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                        </template>
                                        <template x-if="!comment.user?.profile_photo_url">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
                                             :class="comment.user_color || 'bg-gradient-to-br from-red-400 to-red-600'"
                                             x-text="comment.user_initial"></div>
                                        </template>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm font-bold text-white" x-text="comment.user?.display_name || comment.user_name || 'کاربر'"></span>
                                                    <span class="text-xs text-gray-500" x-text="comment.time_ago"></span>
                                                </div>
                                            @if(auth()->check() && auth()->user()->isAdmin())
                                            <div class="relative" x-data="{ open: false }">
                                                <button @click="open = !open" class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-500 hover:text-white hover:bg-white/10 transition-colors opacity-0 group-hover:opacity-100">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                                                </button>
                                                <div x-show="open" x-cloak x-transition @click.outside="open = false"
                                                     class="absolute left-0 top-full mt-1 bg-gray-800 border border-white/10 rounded-xl shadow-2xl min-w-[160px] z-50 overflow-hidden">
                                                    <button @click="deleteComment(comment.id); open = false"
                                                            class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        حذف نظر
                                                    </button>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-300 leading-relaxed" x-text="comment.body"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Loading --}}
                        <div x-show="loading" x-cloak class="flex justify-center py-6">
                            <div class="flex items-center gap-2 text-gray-400 text-sm">
                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                در حال بارگذاری...
                            </div>
                        </div>

                        {{-- Load More --}}
                        <div x-show="hasMorePages && !loading" x-cloak class="text-center mt-6">
                            <button @click="loadMore()"
                                    class="px-6 py-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-300 text-sm font-medium hover:bg-white/10 hover:border-white/20 transition-all">
                                بارگذاری نظرات بیشتر
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Playlist Sidebar --}}
            <div class="w-full xl:w-96 bg-gray-900 border-t xl:border-t-0 xl:border-r border-gray-800 max-h-[85vh] overflow-y-auto scrollbar-hide flex-shrink-0">
                <div class="p-4 space-y-6">

                    {{-- Package Episodes --}}
                    @if($packageEpisodes->isNotEmpty())
                    <div>
                        <h3 class="text-white font-bold text-sm mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            قسمت‌های این مجموعه
                        </h3>
                        <div class="space-y-2">
                            @foreach($packageEpisodes as $index => $related)
                                <a href="{{ route('member.videos.play', $related->slug ?? $related->id) }}"
                                   class="flex items-center gap-3 p-2 rounded-xl transition-colors group {{ ($related->id ?? 0) === ($video->id ?? -1) ? 'bg-white/5 ring-2 ring-red-500' : 'hover:bg-white/5' }}">
                                    <div class="w-28 h-16 rounded-lg overflow-hidden bg-gray-800 flex-shrink-0 relative">
                                        <img src="{{ $related->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/30 transition-colors">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                        <span class="absolute bottom-0.5 left-0.5 px-1.5 py-0.5 rounded bg-black/75 text-white text-[10px]">{{ $related->formatted_duration ?? '??:??' }}</span>
                                        @if(!(auth()->check() && in_array($related->id, auth()->user()->accessiblePackageIds() ?? [])))
                                            <span class="absolute top-0.5 right-0.5 w-4 h-4 rounded bg-black/75 flex items-center justify-center">
                                                <svg class="w-2.5 h-2.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            </span>
                                        @endif
                                        @if(($related->id ?? 0) === ($video->id ?? -1))
                                            <div class="absolute inset-0 bg-red-500/10 flex items-center justify-center">
                                                <div class="w-6 h-6 rounded-full bg-red-500 flex items-center justify-center">
                                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            @php $epNum = $related->packages->first()?->pivot?->episode_number; @endphp
                                            <span class="text-[10px] font-bold text-gray-500 bg-white/5 px-1.5 py-0.5 rounded">{{ $epNum ?? ($index + 1) }}</span>
                                            <h4 class="text-sm font-medium line-clamp-2 {{ ($related->id ?? 0) === ($video->id ?? -1) ? 'text-red-400' : 'text-gray-300 group-hover:text-white' }} transition-colors">{{ $related->title }}</h4>
                                        </div>
                                        <span class="text-xs text-gray-500 mt-1 block">{{ $related->categories->first()->name ?? 'بدون دسته‌بندی' }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Related Videos --}}
                    @if($relatedVideos->isNotEmpty())
                    <div>
                        <h3 class="text-white font-bold text-sm mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            ویدیوهای مرتبط
                        </h3>
                        <div class="space-y-2">
                            @foreach($relatedVideos as $related)
                                <a href="{{ route('member.videos.play', $related->slug ?? $related->id) }}"
                                   class="flex items-center gap-3 p-2 rounded-xl transition-colors group hover:bg-white/5">
                                    <div class="w-28 h-16 rounded-lg overflow-hidden bg-gray-800 flex-shrink-0 relative">
                                        <img src="{{ $related->thumbnail_url ?? '/images/video-placeholder.svg' }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/30 transition-colors">
                                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </div>
                                        <span class="absolute bottom-0.5 left-0.5 px-1.5 py-0.5 rounded bg-black/75 text-white text-[10px]">{{ $related->formatted_duration ?? '??:??' }}</span>
                                        @if(!(auth()->check() && in_array($related->id, auth()->user()->accessiblePackageIds() ?? [])))
                                            <span class="absolute top-0.5 right-0.5 w-4 h-4 rounded bg-black/75 flex items-center justify-center">
                                                <svg class="w-2.5 h-2.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium line-clamp-2 text-gray-300 group-hover:text-white transition-colors">{{ $related->title }}</h4>
                                        <span class="text-xs text-gray-500 mt-1 block">{{ $related->categories->first()->name ?? 'بدون دسته‌بندی' }}</span>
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

@endsection

@push('scripts')
<script>
function videoPlayer() {
    return {
        playing: false,
        currentTime: 0,
        duration: 0,
        progress: 0,
        volume: 1,
        previousVolume: 1,
        playbackSpeed: 1,
        controlsVisible: true,
        controlsTimeout: null,
        resumePosition: {{ $resumePosition ?? 0 }},
        playerError: false,

        init() {
            const video = this.$refs.videoPlayer;
            if (!video) return;

            video.addEventListener('mousemove', () => {
                this.controlsVisible = true;
                clearTimeout(this.controlsTimeout);
                this.controlsTimeout = setTimeout(() => {
                    if (this.playing) this.controlsVisible = false;
                }, 3000);
            });

            document.addEventListener('keydown', (e) => {
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
                if (this.playerError) return;
                switch(e.key) {
                    case ' ':
                    case 'k':
                        e.preventDefault();
                        this.togglePlay();
                        break;
                    case 'ArrowRight':
                        this.skip(10);
                        break;
                    case 'ArrowLeft':
                        this.skip(-10);
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        this.volume = Math.min(1, this.volume + 0.1);
                        this.updateVolume();
                        break;
                    case 'ArrowDown':
                        e.preventDefault();
                        this.volume = Math.max(0, this.volume - 0.1);
                        this.updateVolume();
                        break;
                    case 'f':
                        this.toggleFullscreen();
                        break;
                    case 'm':
                        this.toggleMute();
                        break;
                }
            });
        },

        seekToResume() {
            if (this.resumePosition > 0 && this.$refs.videoPlayer) {
                this.$refs.videoPlayer.currentTime = this.resumePosition;
            }
        },

        togglePlay() {
            if (this.playerError) return;
            const video = this.$refs.videoPlayer;
            if (!video) return;
            if (video.paused) {
                video.play();
                this.playing = true;
            } else {
                video.pause();
                this.playing = false;
            }
        },

        skip(seconds) {
            if (this.playerError) return;
            const video = this.$refs.videoPlayer;
            if (!video) return;
            video.currentTime = Math.max(0, Math.min(video.duration, video.currentTime + seconds));
        },

        seek(event) {
            if (this.playerError) return;
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            const rect = event.currentTarget.getBoundingClientRect();
            const x = event.clientX - rect.left;
            const percentage = x / rect.width;
            video.currentTime = percentage * video.duration;
        },

        updateProgress() {
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            this.currentTime = video.currentTime;
            this.progress = Math.round((video.currentTime / video.duration) * 100);
        },

        onEnded() {
            this.playing = false;
        },

        onCanPlay() {
            this.playerError = false;
        },

        onError() {
            this.playerError = true;
            this.playing = false;
        },

        toggleMute() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            if (video.volume > 0) {
                this.previousVolume = video.volume;
                this.volume = 0;
            } else {
                this.volume = this.previousVolume || 1;
            }
            video.volume = this.volume;
        },

        updateVolume() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            video.volume = this.volume;
            video.muted = this.volume === 0;
        },

        setSpeed(speed) {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            video.playbackRate = speed;
            this.playbackSpeed = speed;
        },

        toggleFullscreen() {
            const container = this.$refs.videoPlayer?.closest('.player-container');
            if (!container) return;
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                container.requestFullscreen();
            }
        },

        formatTime(seconds) {
            if (!seconds || isNaN(seconds)) return '?:??';
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return mins + ':' + (secs < 10 ? '0' : '') + secs;
        }
    };
}

function videoComments(videoId, commentsEnabled) {
    return {
        comments: [],
        newComment: '',
        submitting: false,
        loading: false,
        page: 1,
        lastPage: 1,
        totalComments: {{ $commentsCount }},
        commentsEnabled: commentsEnabled,

        init() {
            this.loadInitialComments();
        },

        get hasMorePages() {
            return this.page < this.lastPage;
        },

        loadInitialComments() {
            this.comments = @json($commentsData);
            this.lastPage = {{ $comments->lastPage() }};
            this.page = {{ $comments->currentPage() }};
        },

        async loadMore() {
            if (this.loading || !this.hasMorePages) return;
            this.loading = true;
            try {
                const response = await fetch('{{ route("videos.comments.index", $video->id) }}?page=' + (this.page + 1), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const data = await response.json();
                if (data.data) {
                    const colors = [
                        'bg-gradient-to-br from-red-400 to-red-600',
                        'bg-gradient-to-br from-blue-400 to-blue-600',
                        'bg-gradient-to-br from-emerald-400 to-emerald-600',
                        'bg-gradient-to-br from-purple-400 to-purple-600',
                        'bg-gradient-to-br from-amber-400 to-amber-600',
                        'bg-gradient-to-br from-cyan-400 to-cyan-600',
                    ];
                    data.data.forEach(comment => {
                        const user = comment.user || {};
                        const displayName = user.display_name || user.name || 'کاربر';
                        const initial = displayName.charAt(0);
                        const colorIndex = (user.id || 0) % colors.length;
                        this.comments.push({
                            id: comment.id,
                            body: comment.body,
                            user: user,
                            user_name: displayName,
                            user_initial: initial,
                            user_color: colors[colorIndex],
                            time_ago: comment.time_ago || 'اکنون'
                        });
                    });
                    this.page = data.current_page;
                    this.lastPage = data.last_page;
                }
            } catch (e) {
                console.error('Failed to load comments:', e);
            }
            this.loading = false;
        },

        async submitComment() {
            if (!this.newComment.trim() || this.submitting) return;
            this.submitting = true;
            try {
                const response = await fetch('{{ route("videos.comments.store", $video->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ body: this.newComment.trim() })
                });
                const data = await response.json();
                if (response.ok && data.comment) {
                    const user = data.comment.user || {};
                    const colors = [
                        'bg-gradient-to-br from-red-400 to-red-600',
                        'bg-gradient-to-br from-blue-400 to-blue-600',
                        'bg-gradient-to-br from-emerald-400 to-emerald-600',
                        'bg-gradient-to-br from-purple-400 to-purple-600',
                        'bg-gradient-to-br from-amber-400 to-amber-600',
                        'bg-gradient-to-br from-cyan-400 to-cyan-600',
                    ];
                    const displayName = user.display_name || user.name || '{{ auth()->user()->displayName ?? "کاربر" }}';
                    const initial = displayName.charAt(0);
                    const colorIndex = (user.id || 0) % colors.length;
                    this.comments.unshift({
                        id: data.comment.id,
                        body: data.comment.body,
                        user: user,
                        user_name: displayName,
                        user_initial: initial,
                        user_color: colors[colorIndex],
                        time_ago: 'اکنون'
                    });
                    this.newComment = '';
                    this.totalComments++;
                }
            } catch (e) {
                console.error('Failed to submit comment:', e);
            }
            this.submitting = false;
        },

        async deleteComment(commentId) {
            try {
                const response = await fetch('{{ route("videos.comments.destroy", [$video->id, "__COMMENT_ID__"]) }}'.replace('__COMMENT_ID__', commentId), {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (response.ok) {
                    this.comments = this.comments.filter(c => c.id !== commentId);
                    this.totalComments = Math.max(0, this.totalComments - 1);
                }
            } catch (e) {
                console.error('Failed to delete comment:', e);
            }
        }
    };
}
</script>
@endpush

