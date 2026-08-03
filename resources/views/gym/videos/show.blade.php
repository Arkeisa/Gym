@extends('layouts.member')

@section('title', ($video->title ?? 'ویدیو') . ' - ویدیوهای باشگاه')

@section('meta')
    <meta name="description" content="{{ $video->short_description ?? $video->description ?? 'ویدیوی آموزشی' }}">
    @if(isset($video))
        <meta property="og:title" content="{{ $video->title }}">
        <meta property="og:image" content="{{ $video->thumbnail_url }}">
    @endif
@endsection

@section('styles')
<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    .player-container video::-webkit-media-controls-panel { background: linear-gradient(transparent, rgba(0,0,0,0.7)); }
    .shimmer { background: linear-gradient(90deg, rgba(255,255,255,0.03) 25%, rgba(255,255,255,0.06) 50%, rgba(255,255,255,0.03) 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
    @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
</style>
@endsection

@section('content')

<section class="pt-16 min-h-screen bg-gray-950"
         x-data="videoPlayer()"
         x-init="init()">

    <div class="max-w-[1500px] mx-auto px-2 sm:px-4 lg:px-6">
        <div class="flex flex-col xl:flex-row xl:gap-6">

            {{-- ===== MAIN CONTENT ===== --}}
            <div class="flex-1 min-w-0 space-y-4">

                {{-- Video Frame --}}
                <div class="relative bg-black rounded-xl overflow-hidden aspect-video max-h-[75vh] player-container group"
                     tabindex="0">

                    @php $mode = $playback['mode'] ?? 'unavailable'; @endphp

                    {{-- PLAYABLE --}}
                    @if($isPlayable)
                        <script>
                        window.GymMediaGuard = (function () {
                            'use strict';
                            var state = {
                                videoId: null,
                                videoCount: 0,
                                sourceCount: 0,
                                oneMainPlayer: true,
                                readyState: 0,
                                networkState: 0,
                                duration: 0,
                                currentTime: 0,
                                paused: true,
                                errorCode: null,
                                errorMessage: '',
                                lastEvent: 'attached',
                                recoveryAttempts: 0,
                                fromBFCache: false,
                                metadataTimeout: false,
                                headClass: '',
                                events: [],
                                attached: false
                            };
                            var callbacks = {};
                            var recoveryDone = false;
                            var metadataTimer = null;
                            var metadataOk = false;
                            var EVENT_NAMES = ['loadstart', 'durationchange', 'loadedmetadata', 'loadeddata', 'canplay', 'canplaythrough', 'progress', 'stalled', 'suspend', 'abort', 'emptied', 'waiting', 'play', 'playing', 'pause', 'seeking', 'seeked', 'error'];

                            function srcPath(el) {
                                var raw = el && el.currentSrc ? el.currentSrc : '';
                                if (!raw && el && el.querySelector) {
                                    var s = el.querySelector('source');
                                    if (s) raw = s.getAttribute('src') || '';
                                }
                                if (!raw) return '';
                                try {
                                    return new URL(raw, window.location.href).pathname;
                                } catch (e) {
                                    return raw.split('?')[0];
                                }
                            }
                            function rangeText(ranges) {
                                var out = [];
                                if (ranges) {
                                    for (var i = 0; i < ranges.length; i++) {
                                        out.push(Math.round(ranges.start(i)) + '-' + Math.round(ranges.end(i)));
                                    }
                                }
                                return out.join(',');
                            }
                            function snapshot(el) {
                                if (!el) return;
                                state.readyState = el.readyState;
                                state.networkState = el.networkState;
                                state.duration = (isFinite(el.duration) && el.duration > 0) ? el.duration : (el.duration || 0);
                                state.currentTime = el.currentTime;
                                state.paused = el.paused;
                                state.errorCode = el.error ? el.error.code : null;
                                state.errorMessage = el.error ? (el.error.message || '') : '';
                                state.currentSrcPath = srcPath(el);
                                state.buffered = rangeText(el.buffered);
                                state.seekable = rangeText(el.seekable);
                            }
                            function record(name, el) {
                                snapshot(el);
                                state.lastEvent = name;
                                state.events.push({
                                    t: Date.now(),
                                    e: name,
                                    rs: state.readyState,
                                    ns: state.networkState,
                                    d: state.duration,
                                    ct: state.currentTime,
                                    err: state.errorCode
                                });
                                if (state.events.length > 80) state.events.shift();
                                if (callbacks.onState) callbacks.onState(state);
                            }
                            function onMetadataReady(el) {
                                metadataOk = true;
                                clearTimeout(metadataTimer);
                                state.metadataTimeout = false;
                                state.headClass = '';
                                if (callbacks.onMetadata) callbacks.onMetadata();
                            }
                            function onErrorEvent(el) {
                                clearTimeout(metadataTimer);
                                if (metadataOk) return;
                                classifyHead(el, function (cls) {
                                    state.headClass = cls;
                                    if (callbacks.onState) callbacks.onState(state);
                                    if (!recoveryDone) attemptRecovery(el, 'error');
                                });
                            }
                            function checkMetadataTimeout(el) {
                                if (metadataOk) return;
                                state.metadataTimeout = true;
                                if (callbacks.onState) callbacks.onState(state);
                                classifyHead(el, function (cls) {
                                    state.headClass = cls;
                                    if (callbacks.onState) callbacks.onState(state);
                                    if (!recoveryDone) attemptRecovery(el, 'timeout');
                                });
                            }
                            function classifyHead(el, done) {
                                var src = el.currentSrc;
                                if (!src && el.querySelector) {
                                    var s = el.querySelector('source');
                                    if (s) src = s.getAttribute('src') || '';
                                }
                                if (!src) { done('empty'); return; }
                                fetch(src, {
                                    method: 'HEAD',
                                    credentials: 'same-origin',
                                    cache: 'no-store'
                                }).then(function (res) {
                                    if (res.status === 403) done('403');
                                    else if (res.status === 404) done('404');
                                    else if (res.status >= 200 && res.status < 300) done('ok');
                                    else done('other');
                                }).catch(function () {
                                    done('network');
                                });
                            }
                            function canReload() {
                                var u;
                                try { u = new URL(window.location.href); } catch (e) { return false; }
                                if (u.searchParams.has('media_refresh')) return false;
                                var key = 'gym_media_reload_' + (state.videoId || 'x');
                                var last = parseInt(sessionStorage.getItem(key) || '0', 10);
                                if (!isNaN(last) && Date.now() - last < 20000) return false;
                                return true;
                            }
                            function reloadPage() {
                                if (!canReload()) return;
                                var key = 'gym_media_reload_' + (state.videoId || 'x');
                                try { sessionStorage.setItem(key, String(Date.now())); } catch (e) {}
                                var u = new URL(window.location.href);
                                u.searchParams.set('media_refresh', '1');
                                window.location.href = u.toString();
                            }
                            function refreshOnce() {
                                if (!canReload()) return;
                                var key = 'gym_media_reload_' + (state.videoId || 'x');
                                try { sessionStorage.setItem(key, String(Date.now())); } catch (e) {}
                                var u = new URL(window.location.href);
                                u.searchParams.set('media_refresh', '1');
                                window.location.replace(u.toString());
                            }
                            function attemptRecovery(el, reason) {
                                if (recoveryDone) return;
                                recoveryDone = true;
                                state.recoveryAttempts += 1;
                                if (callbacks.onRecovery) callbacks.onRecovery(state.recoveryAttempts);
                                var hasSource = !!(el.currentSrc || (el.querySelector && el.querySelector('source')));
                                if (!hasSource) {
                                    reloadPage();
                                    return;
                                }
                                try { el.load(); } catch (e) {}
                                setTimeout(function () {
                                    snapshot(el);
                                    var ok = isFinite(el.duration) && el.duration > 0;
                                    if (ok) {
                                        onMetadataReady(el);
                                        record('recovered', el);
                                        return;
                                    }
                                    reloadPage();
                                }, 2500);
                            }
                            function manualRetry(el) {
                                if (recoveryDone) {
                                    reloadPage();
                                    return;
                                }
                                attemptRecovery(el, 'manual');
                            }
                            function copyReport() {
                                return [
                                    'pathname=' + window.location.pathname,
                                    'videoId=' + (state.videoId || ''),
                                    'readyState=' + state.readyState,
                                    'networkState=' + state.networkState,
                                    'duration=' + state.duration,
                                    'currentTime=' + state.currentTime,
                                    'errorCode=' + state.errorCode,
                                    'lastEvent=' + state.lastEvent,
                                    'recoveryAttempts=' + state.recoveryAttempts,
                                    'fromBFCache=' + state.fromBFCache,
                                    'metadataTimeout=' + state.metadataTimeout,
                                    'headClass=' + state.headClass,
                                    'videoCount=' + state.videoCount,
                                    'sourceCount=' + state.sourceCount,
                                    'oneMainPlayer=' + state.oneMainPlayer,
                                    'events=' + state.events.map(function (x) { return x.e; }).join(',')
                                ].join('\n');
                            }
                            return {
                                state: state,
                                attach: attach,
                                snapshot: snapshot,
                                setCallbacks: function (c) { callbacks = c; },
                                manualRetry: manualRetry,
                                copyReport: copyReport,
                                srcPath: srcPath
                            };
                            function attach(el, opts) {
                                if (!el || el.__gymGuardAttached) return;
                                el.__gymGuardAttached = true;
                                state.attached = true;
                                state.videoId = el.getAttribute('data-video-id');
                                callbacks = opts || callbacks;
                                state.videoCount = document.querySelectorAll('video').length;
                                state.sourceCount = document.querySelectorAll('video source').length;
                                state.oneMainPlayer = document.querySelectorAll('[data-main-video-player]').length === 1;
                                snapshot(el);

                                EVENT_NAMES.forEach(function (name) {
                                    el.addEventListener(name, function () {
                                        if (name === 'error') {
                                            onErrorEvent(el);
                                        } else if (name === 'loadedmetadata' || name === 'loadeddata' || name === 'canplay') {
                                            onMetadataReady(el);
                                        }
                                        record(name, el);
                                    });
                                });

                                if (el.error) {
                                    onErrorEvent(el);
                                }
                                if (el.readyState >= 1 && isFinite(el.duration) && el.duration > 0) {
                                    metadataOk = true;
                                }

                                metadataTimer = setTimeout(function () {
                                    checkMetadataTimeout(el);
                                }, 8000);

                                window.addEventListener('pageshow', function (e) {
                                    if (e.persisted) {
                                        state.fromBFCache = true;
                                        if (callbacks.onState) callbacks.onState(state);
                                        refreshOnce();
                                    }
                                });

                                if (callbacks.onState) callbacks.onState(state);
                            }
                        })();
                        </script>

                        <video x-ref="videoPlayer"
                               data-main-video-player
                               data-video-id="{{ $video->id }}"
                               class="w-full h-full object-contain"
                               poster="{{ $video->thumbnail_url ?? '' }}"
                               preload="metadata"
                               playsinline
                               @loadedmetadata="onLoadedMetadata()"
                               @timeupdate="onTimeUpdate()"
                               @durationchange="onDurationChange()"
                               @progress="onProgress()"
                               @play="playing = true; ended = false"
                               @pause="onPause()"
                               @waiting="onWaiting()"
                               @playing="onPlaying()"
                               @seeking="onSeeking()"
                               @seeked="onSeeked()"
                               @ended="onEnded()"
                                @@error="onPlayerError()"
                               @volumechange="onVolumeChange()"
                               @ratechange="onRateChange()"
                               @fullscreenchange="onFullscreenChange()"
                               @click="togglePlay()"
                               @mousemove="showControls()"
                               @touchstart="onTouchStart()">
                            <source src="{{ URL::temporarySignedRoute('media.stream', now()->addMinutes(config('media.stream_url_ttl_minutes', 60)), ['video' => $video->id]) }}" type="video/mp4">
                        </video>
                        <script>
                        (function () {
                            var el = document.querySelector('[data-main-video-player]');
                            if (el && window.GymMediaGuard) {
                                window.GymMediaGuard.attach(el, {});
                            }
                        })();
                        </script>

                        {{-- Loading overlay --}}
                        <div x-show="loading && !playerError" x-cloak
                             class="absolute inset-0 bg-black/60 flex items-center justify-center z-20">
                            <div class="brand-loader" role="status" aria-label="در حال بارگذاری">
                                <x-brand-loader />
                            </div>
                        </div>

                        {{-- Error overlay --}}
                        <div x-show="playerError" x-cloak
                             class="absolute inset-0 bg-gray-900 flex items-center justify-center z-20">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">بارگذاری ویدیو انجام نشد.</h3>
                                <p class="text-gray-400 text-sm" x-text="mediaFailureMessage">متأسفانه امکان پخش این ویدیو وجود ندارد.</p>
                                <p x-show="mediaFailureHint" x-cloak class="text-amber-400 text-sm mt-1" x-text="mediaFailureHint">لینک پخش نیاز به تازه‌سازی دارد.</p>
                                <button @click="retryPlayback()"
                                        class="mt-4 inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    تلاش مجدد
                                </button>
                            </div>
                        </div>

                        {{-- CENTRAL CONTROLS OVERLAY --}}
                        <div x-show="!playerError && (controlsVisible || !playing || ended)"
                             class="absolute inset-0 flex items-center justify-center z-10 transition-opacity duration-300"
                             :class="(controlsVisible || !playing || ended) ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                            <div class="flex items-center gap-4 sm:gap-5" dir="ltr">
                                <button @click="skip(-10)"
                                        class="w-11 h-11 sm:w-12 sm:h-12 min-w-[44px] min-h-[44px] rounded-full bg-gray-500/30 hover:bg-gray-400/40 flex items-center justify-center transition-colors backdrop-blur-sm border border-white/20"
                                        aria-label="۱۰ ثانیه عقب">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.333 4zM4.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0011 16V8a1 1 0 00-1.6-.8l-5.333 4z"/></svg>
                                </button>
                                <button @click="togglePlay()"
                                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-red-600 hover:bg-red-700 flex items-center justify-center transition-all shadow-2xl shadow-red-600/40"
                                        :aria-label="ended ? 'پخش مجدد' : (playing ? 'توقف' : 'پخش')">
                                    <svg x-show="!playing && !ended" class="w-7 h-7 sm:w-8 sm:h-8 text-white mr-[-2px]" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    <svg x-show="playing" x-cloak class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>
                                    <svg x-show="ended" x-cloak class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </button>
                                <button @click="skip(10)"
                                        class="w-11 h-11 sm:w-12 sm:h-12 min-w-[44px] min-h-[44px] rounded-full bg-gray-500/30 hover:bg-gray-400/40 flex items-center justify-center transition-colors backdrop-blur-sm border border-white/20"
                                        aria-label="۱۰ ثانیه جلو">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.933 12.8a1 1 0 000-1.6L6.6 7.2A1 1 0 005 8v8a1 1 0 001.6.8l5.333-4zM19.933 12.8a1 1 0 000-1.6l-5.333-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.333-4z"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- BOTTOM CONTROLS BAR --}}
                        <div x-show="!playerError"
                             class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/95 via-black/50 to-transparent pt-12 sm:pt-16 pb-2 sm:pb-3 px-2 sm:px-4 transition-opacity duration-300 z-10"
                             :class="(controlsVisible || !playing || ended) ? 'opacity-100' : 'opacity-0 pointer-events-none'"
                             @mouseenter="controlsVisible = true"
                             @mouseleave="scheduleControlsHide()">

                            {{-- Seek bar --}}
                             <div class="relative w-full h-1.5 bg-white/20 rounded-full mb-2 sm:mb-3 cursor-pointer group/seek py-1"
                                  @click="seek($event)"
                                  @mousemove="updateSeekPreview($event)"
                                  @mouseenter="showSeekPreview = true"
                                  @mouseleave="showSeekPreview = false"
                                  @touchstart.prevent="onTouchSeekStart($event)"
                                  @touchmove="onTouchSeekMove($event)"
                                  @touchend="onTouchSeekEnd($event)">
                                 <div class="absolute inset-y-0 left-0 rounded-full transition-all bg-white/10"
                                      :style="'width: ' + bufferedPercent + '%'"></div>
                                 <div class="absolute inset-y-0 left-0 bg-red-600 rounded-full transition-all"
                                      :style="'width: ' + progressPercent + '%'">
                                     <div class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/2 w-4 h-4 bg-red-600 rounded-full shadow-lg opacity-100 sm:opacity-0 sm:group-hover/seek:opacity-100 transition-opacity"></div>
                                 </div>
                                <div x-show="showSeekPreview"
                                     class="absolute -top-8 -translate-x-1/2 bg-black/90 text-white text-xs rounded px-2 py-1 pointer-events-none whitespace-nowrap"
                                     :style="'left: ' + seekPreviewPercent + '%'"
                                     x-text="formatTime(seekPreviewTime)"></div>
                            </div>

                            {{-- Controls row --}}
                            <div class="flex items-center justify-between" dir="ltr">
                                <div class="flex items-center gap-1 sm:gap-2">
                                    <button @click="togglePlay()"
                                             class="min-w-[44px] min-h-[44px] w-8 h-8 sm:w-9 sm:h-9 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors"
                                             :aria-label="ended ? 'پخش مجدد' : (playing ? 'توقف' : 'پخش')">
                                        <svg x-show="!playing && !ended" class="w-4 h-4 sm:w-5 sm:h-5 text-white mr-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        <svg x-show="playing" x-cloak class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>
                                        <svg x-show="ended" x-cloak class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    </button>

                                    <button @click="toggleMute()"
                                             class="min-w-[44px] min-h-[44px] w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors"
                                             :aria-label="muted ? 'فعال کردن صدا' : 'بی‌صدا'">
                                        <svg x-show="!muted" class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                        <svg x-show="muted" x-cloak class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" clip-rule="evenodd"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                    </button>

                                    <div class="flex items-center gap-1.5">
                                        <input type="range" min="0" max="1" step="0.05"
                                               x-model="volume" @input="updateVolume()"
                                               class="w-20 h-1 bg-white/20 rounded-full appearance-none cursor-pointer accent-red-500"
                                               dir="ltr"
                                               aria-label="میزان صدا">
                                    </div>

                                    <span class="text-sm text-gray-300 font-mono mx-1 whitespace-nowrap" dir="ltr">
                                        <span x-text="formatTime(currentTime)">00:00</span>
                                        <span class="text-gray-500 mx-0.5">/</span>
                                        <span x-text="formatTime(duration)">--:--</span>
                                    </span>
                                </div>

                                <div class="flex items-center gap-1 sm:gap-2">
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = !open"
                                                class="px-2 py-1 rounded bg-white/10 text-gray-300 text-xs font-medium hover:bg-white/20 transition-colors min-w-[36px]"
                                                aria-label="سرعت پخش">
                                            <span x-text="playbackSpeed + 'x'">1x</span>
                                        </button>
                                        <div x-show="open" x-cloak x-transition @click.outside="open = false"
                                             class="absolute bottom-full mb-2 left-0 bg-gray-800 rounded-xl py-2 shadow-xl min-w-[80px] border border-white/10">
                                            @foreach([0.5, 0.75, 1, 1.25, 1.5, 2] as $speed)
                                                <button @click="setSpeed({{ $speed }}); open = false"
                                                        class="block w-full text-right px-4 py-1.5 text-sm hover:bg-white/10 transition-colors"
                                                        :class="playbackSpeed === {{ $speed }} ? 'text-red-400 font-medium' : 'text-gray-300'">
                                                    {{ $speed }}x
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <button @click="togglePip()"
                                             x-show="pipSupported"
                                             class="min-w-[44px] min-h-[44px] w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors"
                                             aria-label="تصویر در تصویر">
                                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v4m-2 4h2a2 2 0 012 2v2a2 2 0 01-2 2h-6m-8 0a2 2 0 01-2-2v-2a2 2 0 012-2h2"/></svg>
                                    </button>

                                    <button @click="toggleFullscreen()"
                                             class="min-w-[44px] min-h-[44px] w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center transition-colors"
                                             :aria-label="fullscreen ? 'خروج از تمام‌صفحه' : 'تمام‌صفحه'">
                                        <svg x-show="!fullscreen" class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                        <svg x-show="fullscreen" x-cloak class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9V4.5M9 9H4.5M9 9L3.75 3.75M9 15v4.5M9 15H4.5M9 15l-5.25 5.25M15 9h4.5M15 9V4.5M15 9l5.25-5.25M15 15h4.5M15 15v4.5m0-4.5l5.25 5.25"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    {{-- LOCKED --}}
                    @elseif($mode === 'locked')
                        <div class="absolute inset-0 rounded-xl overflow-hidden ring-1 ring-amber-500/30 ring-offset-0 shadow-[0_0_30px_-5px_rgba(245,158,11,0.15)]">
                            @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}"
                                     alt="{{ $video->title }}"
                                     class="absolute inset-0 w-full h-full object-cover blur-md opacity-40 scale-110">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-b from-gray-900/95 via-gray-900/90 to-gray-900/95"></div>
                            <div class="relative z-10 w-full h-full flex items-center justify-center p-4 sm:p-6">
                                <div class="text-center max-w-sm w-full">
                                    <div class="w-16 h-16 mx-auto mb-5 rounded-full bg-amber-500/15 flex items-center justify-center ring-1 ring-amber-500/25">
                                        <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    </div>
                                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">{{ $saleInfo['lockedHeading'] ?? 'این ویدیو قفل است' }}</h3>
                                    <p class="text-sm text-gray-400 leading-relaxed mb-5">{{ $saleInfo['lockedMessage'] ?? '' }}</p>

                                    @if($saleInfo['saleType'] === 'standalone_paid')
                                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                                            <p class="text-xs text-gray-400 mb-1">قیمت ویدیو</p>
                                            <p class="text-2xl sm:text-3xl font-bold text-amber-400 mb-4">{{ $saleInfo['formattedPriceFull'] ?? formatToman($video->price) }}</p>
                                            <a href="{{ $saleInfo['purchaseUrl'] ?? '#' }}"
                                               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-l from-red-500 to-red-600 text-white font-bold hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-600/20 w-full justify-center text-sm sm:text-base">
                                                {{ $saleInfo['purchaseLabel'] ?? 'خرید ویدیو' }}
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                        </div>
                                    @elseif($saleInfo['saleType'] === 'package_video' && $saleInfo['associatedPackage'])
                                        @php $pkg = $saleInfo['associatedPackage']; @endphp
                                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                                            <p class="text-white font-medium text-sm mb-1">{{ $pkg->name }}</p>
                                            <p class="text-2xl sm:text-3xl font-bold text-amber-400 mb-4">{{ formatToman($pkg->price) }}</p>
                                            <form method="POST" action="{{ $saleInfo['purchaseUrl'] ?? route('member.cart.add', $pkg) }}">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-l from-red-500 to-red-600 text-white font-bold hover:from-red-600 hover:to-red-700 transition-all shadow-lg shadow-red-600/20 w-full justify-center text-sm sm:text-base">
                                                    {{ $saleInfo['purchaseLabel'] ?? 'افزودن به سبد خرید' }}
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <p class="text-gray-400 text-sm">این ویدیو در حال حاضر قابل خرید نیست.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                    {{-- PROCESSING --}}
                    @elseif($mode === 'processing')
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <svg class="w-16 h-16 mx-auto mb-4 text-amber-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <h3 class="text-lg font-bold text-white mb-1">ویدیو در حال پردازش است</h3>
                                <p class="text-gray-400 text-sm">پس از اتمام پردازش، ویدیو قابل پخش خواهد بود.</p>
                            </div>
                        </div>

                    {{-- FAILED --}}
                    @elseif($mode === 'failed')
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">پردازش ویدیو با خطا مواجه شد</h3>
                                <p class="text-gray-400 text-sm">{{ $playback['message'] ?? 'لطفاً بعداً تلاش کنید.' }}</p>
                            </div>
                        </div>

                    {{-- UNAVAILABLE --}}
                    @else
                        <div class="absolute inset-0 bg-gray-900 flex items-center justify-center">
                            <div class="text-center px-8">
                                <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">ویدیو در دسترس نیست</h3>
                                <p class="text-gray-400 text-sm">{{ $playback['message'] ?? 'این ویدیو در حال حاضر در دسترس نیست.' }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                @if($isPlayable && request()->has('media_debug'))
                {{-- Temporary diagnostic panel — only rendered with ?media_debug=1 --}}
                <div id="media-debug-panel"
                     data-video-id="{{ $video->id }}"
                     dir="ltr"
                     class="fixed bottom-2 left-2 z-[100] bg-gray-900/95 text-gray-100 text-[11px] font-mono rounded-lg border border-amber-500/30 p-3 max-w-sm w-72 space-y-2 shadow-2xl">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-bold text-amber-400">Media Debug</span>
                        <button id="media-debug-copy"
                                class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-gray-200">
                            کپی گزارش پخش
                        </button>
                    </div>
                    <div id="media-debug-body" class="whitespace-pre-wrap break-all"></div>
                    <div id="media-debug-events" class="max-h-24 overflow-auto whitespace-pre-wrap break-all text-gray-400"></div>
                </div>
                <!-- /media-debug-panel -->
                <script>
                (function () {
                    var body = document.getElementById('media-debug-body');
                    var evt = document.getElementById('media-debug-events');
                    if (!body) return;
                    function fmt(v) {
                        if (v === null || v === undefined || isNaN(v)) return '?';
                        return Math.round(v * 100) / 100;
                    }
                    function refresh() {
                        var s = (window.GymMediaGuard && window.GymMediaGuard.state) || {};
                        body.textContent = [
                            'videoId=' + (s.videoId || ''),
                            'videos=' + s.videoCount + ' sources=' + s.sourceCount + ' oneMain=' + s.oneMainPlayer,
                            'readyState=' + s.readyState + ' networkState=' + s.networkState,
                            'duration=' + fmt(s.duration) + ' currentTime=' + fmt(s.currentTime),
                            'error=' + s.errorCode + ' lastEvent=' + s.lastEvent,
                            'recovery=' + s.recoveryAttempts + ' bfcache=' + s.fromBFCache + ' timeout=' + s.metadataTimeout,
                            'head=' + s.headClass
                        ].join('\n');
                        evt.textContent = (s.events || []).slice(-14).map(function (x) {
                            return x.e + '@' + fmt(x.ct);
                        }).join(' | ');
                    }
                    refresh();
                    setInterval(refresh, 500);
                    var btn = document.getElementById('media-debug-copy');
                    if (btn) {
                        btn.addEventListener('click', function () {
                            var text = (window.GymMediaGuard && window.GymMediaGuard.copyReport())
                                || 'guard unavailable';
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(text).then(function () {});
                            } else {
                                var ta = document.createElement('textarea');
                                ta.value = text;
                                document.body.appendChild(ta);
                                ta.select();
                                try { document.execCommand('copy'); } catch (e) {}
                                document.body.removeChild(ta);
                            }
                        });
                    }
                })();
                </script>
                @endif

                {{-- Title --}}
                <div class="px-1">
                    <h1 class="text-xl sm:text-2xl font-bold text-white leading-tight">{{ $video->title }}</h1>
                </div>

                {{-- Action Row --}}
                <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($video->is_free)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-emerald-500/15 text-emerald-400 text-xs font-bold border border-emerald-500/20">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                رایگان
                            </span>
                        @endif
                        @if($video->is_package_only)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-amber-500/15 text-amber-400 text-xs font-bold border border-amber-500/20">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                فقط پکیج
                            </span>
                        @endif
                        @if($video->formatted_duration)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-white/5 text-gray-400 text-xs font-medium border border-white/5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $video->formatted_duration }}
                            </span>
                        @endif
                        @if($video->difficulty)
                            <span class="px-3 py-1 rounded-lg text-xs font-bold border
                                {{ $video->difficulty === 'beginner' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : ($video->difficulty === 'intermediate' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20') }}">
                                {{ $video->difficulty === 'beginner' ? 'مبتدی' : ($video->difficulty === 'intermediate' ? 'متوسط' : 'پیشرفته') }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <button id="share-btn"
                                onclick="shareVideo()"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 text-gray-400 text-sm font-medium hover:bg-red-500/10 hover:text-red-400 border border-white/5 hover:border-red-500/20 transition-all"
                                aria-label="اشتراک‌گذاری">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                            اشتراک‌گذاری
                        </button>
                    </div>
                </div>

                {{-- Trainer Row --}}
                <div class="flex items-center gap-3 px-1 py-3">
                    @php $uploader = $video->uploader; @endphp
                    @if($uploader)
                        @if($uploader->profile_photo_url)
                            <img src="{{ $uploader->profile_photo_url }}"
                                 alt="{{ $uploader->displayName }}"
                                 class="w-11 h-11 rounded-full object-cover border-2 border-white/10">
                        @else
                            <div class="w-11 h-11 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white font-bold shadow-inner">
                                {{ mb_substr($uploader->displayName, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-white leading-tight">{{ $uploader->displayName }}</p>
                            <p class="text-xs text-gray-500">مربی باشگاه</p>
                        </div>
                    @else
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-gray-600 to-gray-700 flex items-center justify-center text-white font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">مربی باشگاه</p>
                        </div>
                    @endif
                </div>

                {{-- Category Badges --}}
                @if($video->categories->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2 px-1">
                    @foreach($video->categories as $cat)
                        <a href="{{ route('videos.index', ['category' => $cat->slug]) }}"
                           class="px-3 py-1.5 rounded-lg bg-emerald-500/10 text-emerald-400 text-xs font-medium hover:bg-emerald-500/20 transition-colors border border-emerald-500/20">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
                @endif

                {{-- Description --}}
                @if($video->description || $video->short_description)
                <div class="bg-[#181b22] rounded-xl border border-white/5 p-4 sm:p-5" x-data="{ expanded: false }">
                    <div class="text-sm text-gray-300 leading-relaxed whitespace-pre-line"
                         :class="expanded ? '' : 'line-clamp-3'">
                        {{ $video->short_description ?? $video->description }}
                    </div>
                    @if(mb_strlen($video->short_description ?? $video->description ?? '') > 200)
                        <button @click="expanded = !expanded"
                                class="mt-2 text-sm text-red-400 hover:text-red-300 font-medium transition-colors">
                            <span x-show="!expanded">نمایش بیشتر</span>
                            <span x-show="expanded" x-cloak>نمایش کمتر</span>
                        </button>
                    @endif
                </div>
                @endif

                {{-- Comments Section --}}
                <div x-data="videoComments()" class="bg-[#181b22] rounded-xl border border-white/5 p-4 sm:p-5">
                    <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        دیدگاه‌ها
                        <span class="text-xs font-normal px-2 py-0.5 rounded-full bg-white/10 text-gray-400">{{ $commentsCount }}</span>
                    </h2>

                    @if(!$video->comments_enabled)
                        <div class="text-center py-6">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            <p class="text-gray-500 text-sm">نظرات برای این ویدیو غیرفعال است.</p>
                        </div>
                    @else
                        @auth
                        <div class="mb-6">
                            <div class="flex gap-3">
                                @if(auth()->user()->profile_photo_url)
                                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->displayName }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                        {{ mb_substr(auth()->user()->displayName, 0, 1) }}
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <textarea x-model="newComment"
                                              @keydown.enter.meta="submit()"
                                              @keydown.enter.ctrl="submit()"
                                              rows="2"
                                              placeholder="دیدگاه خود را بنویسید..."
                                              class="w-full rounded-xl bg-white/5 border border-white/10 px-4 py-3 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-red-500/50 resize-none"></textarea>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-500">Ctrl+Enter برای ارسال</span>
                                        <button @click="submit()"
                                                :disabled="!newComment.trim() || submitting"
                                                class="px-5 py-2 rounded-xl bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            <span x-show="!submitting">ارسال</span>
                                            <span x-show="submitting" x-cloak>در حال ارسال...</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="mb-6 text-center py-3 rounded-xl bg-white/5 border border-white/10">
                            <p class="text-gray-400 text-sm">برای ثبت نظر باید <a href="{{ route('login') }}" class="text-red-400 hover:text-red-300 font-medium">وارد شوید</a>.</p>
                        </div>
                        @endauth

                        <div class="space-y-4">
                            <template x-for="comment in comments" :key="comment.id">
                                <div class="flex gap-3 pt-4 border-t border-white/5 first:border-0 first:pt-0">
                                    <template x-if="comment.user?.profile_photo_url">
                                        <img :src="comment.user.profile_photo_url" :alt="comment.user.display_name" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                    </template>
                                    <template x-if="!comment.user?.profile_photo_url">
                                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
                                             :class="['bg-gradient-to-br from-red-500 to-red-600', 'from-blue-500 to-blue-600', 'from-emerald-500 to-emerald-600', 'from-purple-500 to-purple-600', 'from-amber-500 to-amber-600'][comment.user_id % 5]">
                                            <span x-text="(comment.user?.display_name || '?').charAt(0)"></span>
                                        </div>
                                    </template>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <span class="text-sm font-medium text-white" x-text="comment.user?.display_name || 'کاربر'"></span>
                                            <span class="text-xs text-gray-500" x-text="timeAgo(comment.created_at)"></span>
                                        </div>
                                        <p class="text-sm text-gray-300 leading-relaxed" x-text="comment.body"></p>
                                    </div>
                                    <div x-show="isAdmin" class="relative flex-shrink-0">
                                        <button @click="activeMenu = activeMenu === comment.id ? null : comment.id" class="p-1.5 rounded-lg hover:bg-white/10 text-gray-500 hover:text-white transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></svg>
                                        </button>
                                        <div x-show="activeMenu === comment.id" x-cloak @click.outside="activeMenu = null" class="absolute left-0 mt-1 w-32 bg-gray-800 rounded-xl shadow-xl border border-white/10 py-1 z-20">
                                            <button @click="deleteComment(comment.id)" class="w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">حذف نظر</button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div x-show="nextPageUrl && !loadingMore" class="text-center mt-5">
                            <button @click="loadMore()" class="px-6 py-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-400 text-sm font-medium hover:bg-white/10 hover:text-white transition-all">
                                بارگذاری نظرات بیشتر
                            </button>
                        </div>
                        <div x-show="loadingMore" x-cloak class="text-center mt-5">
                            <span class="text-sm text-gray-500">در حال بارگذاری...</span>
                        </div>
                        <div x-show="comments.length === 0 && !loading" x-cloak class="text-center py-8">
                            <svg class="w-10 h-10 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <p class="text-gray-500 text-sm">هنوز نظری ثبت نشده است.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ===== SIDEBAR ===== --}}
            <div class="w-full xl:w-[350px] xl:flex-shrink-0 mt-6 xl:mt-0 space-y-5">
                <div class="xl:sticky xl:top-28 space-y-5 max-h-[calc(100vh-8rem)] xl:overflow-y-auto scrollbar-hide">

                    {{-- Package Episodes --}}
                    @if($packageEpisodes->isNotEmpty())
                    <div class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                        <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            قسمت‌های این مجموعه
                        </h3>
                        <div class="space-y-2">
                            @foreach($packageEpisodes as $episode)
                                @php
                                    $isCurrent = $episode->id === $video->id;
                                    $accessStatus = $episodeAccess[$episode->id] ?? 'locked';
                                @endphp
                                <a href="{{ route('videos.show', $episode->slug) }}"
                                   class="flex items-center gap-3 p-2 rounded-xl transition-colors group {{ $isCurrent ? 'bg-white/5 ring-1 ring-red-500/50' : 'hover:bg-white/5' }}">
                                    <div class="w-24 h-14 rounded-lg overflow-hidden bg-white/5 flex-shrink-0 relative">
                                        <img src="{{ $episode->thumbnail_url ?? '' }}"
                                             alt="{{ $episode->title }}"
                                             class="w-full h-full object-cover"
                                             loading="lazy">
                                        @if($episode->formatted_duration)
                                            <span class="absolute bottom-0.5 left-0.5 px-1.5 py-0.5 rounded bg-black/80 text-white text-[10px] leading-none">{{ $episode->formatted_duration }}</span>
                                        @endif
                                        @if($accessStatus === 'free')
                                            <span class="absolute top-0.5 right-0.5 px-1.5 py-0.5 rounded bg-emerald-500/80 text-white text-[9px] font-bold leading-none">رایگان</span>
                                        @elseif($accessStatus === 'locked')
                                            <span class="absolute top-0.5 right-0.5 w-4 h-4 rounded bg-black/70 flex items-center justify-center">
                                                <svg class="w-2.5 h-2.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            </span>
                                        @endif
                                        @if($isCurrent)
                                            <div class="absolute inset-0 flex items-center justify-center bg-red-500/10">
                                                <div class="w-5 h-5 rounded-full bg-red-500 flex items-center justify-center">
                                                    <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        @php $epNum = $episode->packages->first()?->pivot?->episode_number; @endphp
                                        @if($epNum)
                                            <span class="text-[10px] font-bold text-gray-500">قسمت {{ $epNum }}</span>
                                        @endif
                                        <h4 class="text-xs font-medium {{ $isCurrent ? 'text-red-400' : 'text-gray-300 group-hover:text-white' }} transition-colors line-clamp-2 leading-relaxed mt-0.5">{{ $episode->title }}</h4>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Related Videos --}}
                    @if($relatedVideos->isNotEmpty())
                    <div class="bg-[#181b22] rounded-xl border border-white/5 p-4">
                        <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            ویدیوهای مرتبط
                        </h3>
                        <div class="space-y-2">
                            @foreach($relatedVideos as $related)
                                @php $accessStatus = $relatedAccess[$related->id] ?? 'locked'; @endphp
                                <a href="{{ route('videos.show', $related->slug) }}"
                                   class="flex items-center gap-3 p-2 rounded-xl transition-colors group hover:bg-white/5">
                                    <div class="w-24 h-14 rounded-lg overflow-hidden bg-white/5 flex-shrink-0 relative">
                                        <img src="{{ $related->thumbnail_url ?? '' }}"
                                             alt="{{ $related->title }}"
                                             class="w-full h-full object-cover"
                                             loading="lazy">
                                        @if($related->formatted_duration)
                                            <span class="absolute bottom-0.5 left-0.5 px-1.5 py-0.5 rounded bg-black/80 text-white text-[10px] leading-none">{{ $related->formatted_duration }}</span>
                                        @endif
                                        @if($accessStatus === 'free')
                                            <span class="absolute top-0.5 right-0.5 px-1.5 py-0.5 rounded bg-emerald-500/80 text-white text-[9px] font-bold leading-none">رایگان</span>
                                        @elseif($accessStatus === 'locked')
                                            <span class="absolute top-0.5 right-0.5 w-4 h-4 rounded bg-black/70 flex items-center justify-center">
                                                <svg class="w-2.5 h-2.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs font-medium text-gray-300 group-hover:text-white transition-colors line-clamp-2 leading-relaxed">{{ $related->title }}</h4>
                                        @if($related->categories->isNotEmpty())
                                            <span class="text-[10px] text-gray-500 mt-0.5 block">{{ $related->categories->first()->name }}</span>
                                        @endif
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
function videoPlayer() {
    return {
        playing: false,
        ended: false,
        currentTime: 0,
        duration: 0,
        progressPercent: 0,
        bufferedPercent: 0,
        volume: 1,
        previousVolume: 1,
        muted: false,
        playbackSpeed: 1,
        controlsVisible: true,
        controlsTimeout: null,
        controlsHideTimer: null,
        loading: true,
        playerError: false,
        showSeekPreview: false,
        seekPreviewPercent: 0,
        seekPreviewTime: 0,
        resumePosition: {{ $resumePosition ?? 0 }},
        progressSaveTimer: null,
        progressSaveIntervalMs: 15000,
        progressMinDelta: 5,
        savingProgress: false,
        pendingProgress: null,
        lastSavedPosition: 0,
        seekPendingPosition: null,
        seeking_: false,
        touchSeeking: false,
        fullscreen: false,
        pipSupported: typeof document !== 'undefined' && 'pictureInPictureEnabled' in document,
        mediaErrorCode: null,
        mediaFailureMessage: 'متأسفانه امکان پخش این ویدیو وجود ندارد.',
        mediaFailureHint: '',
        lastMediaEvent: 'none',
        recoveryAttempts: 0,
        headClass: '',
        metadataTimedOut: false,
        fromBFCache: false,

        init() {
            const video = this.$refs.videoPlayer;
            if (!video) return;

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
                        e.preventDefault();
                        this.skip(10);
                        break;
                    case 'ArrowLeft':
                        e.preventDefault();
                        this.skip(-10);
                        break;
                    case 'j':
                        e.preventDefault();
                        this.skip(-10);
                        break;
                    case 'l':
                        e.preventDefault();
                        this.skip(10);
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
                        e.preventDefault();
                        this.toggleFullscreen();
                        break;
                    case 'm':
                        e.preventDefault();
                        this.toggleMute();
                        break;
                }
            });

            window.addEventListener('beforeunload', () => {
                this.saveProgressKeepalive();
            });

            window.addEventListener('pagehide', () => {
                this.saveProgressKeepalive();
            });

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    this.saveProgressKeepalive();
                } else if (this.playing && !this.progressSaveTimer) {
                    this.scheduleProgressSave();
                }
            });

            this.syncWithGuard();
        },

        showControls() {
            this.controlsVisible = true;
            clearTimeout(this.controlsTimeout);
            this.controlsTimeout = setTimeout(() => {
                if (this.playing && !this.ended) this.controlsVisible = false;
            }, 3000);
        },

        scheduleControlsHide() {
            clearTimeout(this.controlsHideTimer);
            this.controlsHideTimer = setTimeout(() => {
                if (this.playing && !this.ended) this.controlsVisible = false;
            }, 3000);
        },

        onTouchStart() {
            this.controlsVisible = !this.controlsVisible;
            clearTimeout(this.controlsTimeout);
            if (this.controlsVisible) {
                this.controlsTimeout = setTimeout(() => {
                    if (this.playing && !this.ended) this.controlsVisible = false;
                }, 4000);
            }
        },

        onLoadedMetadata() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            this.duration = video.duration;
            this.loading = false;
            if (this.resumePosition > 0.5 && this.resumePosition < video.duration - 1) {
                video.currentTime = this.resumePosition;
            }
        },

        onTimeUpdate() {
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            this.currentTime = video.currentTime;
            this.progressPercent = (video.currentTime / video.duration) * 100;
        },

        onDurationChange() {
            const video = this.$refs.videoPlayer;
            if (video) this.duration = video.duration;
        },

        onProgress() {
            const video = this.$refs.videoPlayer;
            if (!video || !video.buffered || !video.buffered.length) return;
            const end = video.buffered.end(video.buffered.length - 1);
            this.bufferedPercent = (end / video.duration) * 100;
        },

        onWaiting() {
            this.loading = true;
        },

        onPlaying() {
            this.loading = false;
            this.playerError = false;
            this.ended = false;
            this.scheduleProgressSave();
        },

        onPause() {
            this.playing = false;
            this.queueProgressSave(true);
        },

        onSeeking() {
            this.seeking_ = true;
            const video = this.$refs.videoPlayer;
            if (video) this.seekPendingPosition = video.currentTime;
        },

        onSeeked() {
            this.seeking_ = false;
            this.queueProgressSave(true);
        },

        onEnded() {
            this.playing = false;
            this.ended = true;
            this.controlsVisible = true;
            this.queueProgressSave(true);
            this.markComplete();
        },

        onPlayerError() {
            this.playerError = true;
            this.loading = false;
            this.playing = false;
            this.mediaErrorCode = this.$refs.videoPlayer?.error?.code ?? null;
        },

        onVolumeChange() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            this.volume = video.volume;
            this.muted = video.muted;
        },

        onRateChange() {
            const video = this.$refs.videoPlayer;
            if (video) this.playbackSpeed = video.playbackRate;
        },

        onFullscreenChange() {
            this.fullscreen = !!document.fullscreenElement;
        },

        togglePlay() {
            if (this.playerError) return;
            const video = this.$refs.videoPlayer;
            if (!video) return;
            if (this.ended) {
                this.ended = false;
                video.currentTime = 0;
                video.play();
            } else if (video.paused) {
                video.play();
            } else {
                video.pause();
            }
        },

        skip(seconds) {
            if (this.playerError) return;
            const video = this.$refs.videoPlayer;
            if (!video) return;
            video.currentTime = Math.max(0, Math.min(video.duration || 0, video.currentTime + seconds));
            this.showControls();
        },

        seek(event) {
            if (this.playerError || this.touchSeeking) return;
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            const rect = event.currentTarget.getBoundingClientRect();
            const clientX = event.clientX ?? event.changedTouches?.[0]?.clientX;
            if (clientX == null) return;
            video.currentTime = Math.max(0, (clientX - rect.left) / rect.width * video.duration);
        },

        updateSeekPreview(event) {
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            const rect = event.currentTarget.getBoundingClientRect();
            const clientX = event.clientX ?? event.touches?.[0]?.clientX;
            if (clientX == null) return;
            const pct = Math.max(0, Math.min(100, (clientX - rect.left) / rect.width * 100));
            this.seekPreviewPercent = pct;
            this.seekPreviewTime = (pct / 100) * video.duration;
        },

        onTouchSeekStart(event) {
            this.touchSeeking = true;
            this.showSeekPreview = true;
            this.updateSeekPreview(event);
        },

        onTouchSeekMove(event) {
            if (!this.touchSeeking) return;
            event.preventDefault();
            this.updateSeekPreview(event);
        },

        onTouchSeekEnd(event) {
            if (!this.touchSeeking) return;
            this.touchSeeking = false;
            this.showSeekPreview = false;
            this.seek(event);
        },

        toggleMute() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            if (video.volume > 0) {
                this.previousVolume = video.volume;
                video.volume = 0;
                video.muted = true;
            } else {
                video.volume = this.previousVolume || 1;
                video.muted = false;
            }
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

        togglePip() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            if (document.pictureInPictureElement) {
                document.exitPictureInPicture();
            } else if (document.pictureInPictureEnabled) {
                video.requestPictureInPicture();
            }
        },

        scheduleProgressSave() {
            if (this.progressSaveTimer) return;
            this.progressSaveTimer = setInterval(() => {
                this.saveProgressIfNeeded();
            }, this.progressSaveIntervalMs);
        },

        saveProgressIfNeeded() {
            if (this.playerError || !this.playing) return;
            this.queueProgressSave(false);
        },

        queueProgressSave(force) {
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            const position = Math.round(this.seekPendingPosition !== null ? this.seekPendingPosition : video.currentTime);
            this.seekPendingPosition = null;
            const totalWatched = Math.round(video.currentTime);
            if (!force && Math.abs(position - this.lastSavedPosition) < this.progressMinDelta) return;
            if (this.savingProgress) {
                this.pendingProgress = { position, total_watched: totalWatched };
                return;
            }
            this.doSaveProgress({ position, total_watched: totalWatched });
        },

        doSaveProgress(data) {
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            this.savingProgress = true;
            @auth
            fetch('{{ route("member.videos.progress", $video->id) }}', {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ position: data.position, total_watched: data.total_watched }),
            }).catch(() => {}).finally(() => {
                this.savingProgress = false;
                this.lastSavedPosition = data.position;
                if (this.pendingProgress) {
                    const next = this.pendingProgress;
                    this.pendingProgress = null;
                    this.doSaveProgress(next);
                }
            });
            @endauth
        },

        saveProgressKeepalive() {
            const video = this.$refs.videoPlayer;
            if (!video || !video.duration) return;
            const pending = this.pendingProgress;
            const position = pending ? pending.position : Math.round(this.seekPendingPosition !== null ? this.seekPendingPosition : video.currentTime);
            const totalWatched = pending ? pending.total_watched : Math.round(video.currentTime);
            this.pendingProgress = null;
            @auth
            fetch('{{ route("member.videos.progress", $video->id) }}', {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ position, total_watched: totalWatched }),
            }).catch(() => {});
            @endauth
        },

        markComplete() {
            @auth
            fetch('{{ route("member.videos.complete", $video->id) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json',
                },
            }).catch(() => {});
            @endauth
        },

        syncWithGuard() {
            if (!window.GymMediaGuard) return;
            const self = this;
            window.GymMediaGuard.setCallbacks({
                onState: (s) => {
                    self.lastMediaEvent = s.lastEvent;
                    self.recoveryAttempts = s.recoveryAttempts;
                    self.headClass = s.headClass;
                    self.metadataTimedOut = s.metadataTimeout;
                    self.fromBFCache = s.fromBFCache;
                    self.mediaErrorCode = s.errorCode;
                    if (s.lastEvent === 'error' || s.metadataTimeout) {
                        self.playerError = true;
                    }
                    self.mediaFailureMessage = self.failureMessageFor(s.headClass, s.errorCode, s.lastEvent);
                    self.mediaFailureHint = (s.headClass === '403' || s.headClass === 'empty') ? 'لینک پخش نیاز به تازه‌سازی دارد.' : '';
                    if (s.lastEvent === 'playing') {
                        self.playerError = false;
                    }
                },
                onMetadata: () => {
                    self.playerError = false;
                    self.metadataTimedOut = false;
                    self.mediaFailureMessage = '';
                    self.mediaFailureHint = '';
                    self.headClass = '';
                },
                onRecovery: (n) => {
                    self.recoveryAttempts = n;
                },
            });
        },

        failureMessageFor(headClass, errorCode, lastEvent) {
            if (headClass === '403') return 'لینک پخش منقضی شده است. صفحه را تازه‌سازی کنید.';
            if (headClass === '404') return 'فایل ویدیو در دسترس نیست.';
            if (headClass === 'other' || headClass === 'network') return 'ارتباط با ویدیو برقرار نشد. دوباره تلاش کنید.';
            if (errorCode !== null) return 'بارگذاری ویدیو انجام نشد.';
            if (headClass === 'empty' || lastEvent === 'error') return 'بارگذاری ویدیو انجام نشد.';
            return 'بارگذاری ویدیو انجام نشد.';
        },

        retryPlayback() {
            const video = this.$refs.videoPlayer;
            if (!video) return;
            if (window.GymMediaGuard) {
                window.GymMediaGuard.manualRetry(video);
            } else {
                window.location.reload();
            }
        },

        formatTime(seconds) {
            if (seconds === null || seconds === undefined || isNaN(seconds) || seconds < 0) return '--:--';
            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = Math.floor(seconds % 60);
            if (h > 0) {
                return (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
            }
            return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }
    };
}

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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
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

function shareVideo() {
    const url = window.location.href;
    if (navigator.share) {
        navigator.share({
            title: '{{ $video->title }}',
            url: url,
        }).catch(() => {});
    } else if (navigator.clipboard && navigator.clipboard.writeText) {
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

@endsection
