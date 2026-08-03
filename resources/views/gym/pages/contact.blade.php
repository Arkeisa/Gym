@extends('gym.layouts.app')

@section('title', 'تماس با ما')

@section('meta')
<meta name="description" content="راه‌های ارتباط با باشگاه قدرت؛ تلفن، ایمیل و آدرس">
@endsection

@section('content')
<div class="gym-public-page">
    <x-public.ambient />
    <div class="gym-public-page__content">

<div class="min-h-screen bg-transparent">

    {{-- Hero Banner --}}
    <section class="relative overflow-hidden py-24 sm:py-32">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b0d10]/65 via-[#111318]/45 to-[#0b0d10]/65"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-600/10 rounded-full blur-[150px] pointer-events-none"></div>
        <div class="absolute -top-32 -right-32 w-80 h-80 bg-red-500/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-red-700/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 text-center">
            <span class="inline-block mb-6 px-4 py-1.5 text-xs font-semibold tracking-widest uppercase text-red-400 bg-red-500/10 border border-red-500/20 rounded-full">باشگاه قدرت</span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight">
                تماس با <span class="text-red-500">ما</span>
            </h1>
            <p class="mt-6 text-lg text-gray-400 max-w-2xl mx-auto leading-relaxed">
                هر سوالی درباره باشگاه، پکیج‌ها یا برنامه‌های تمرینی دارید، با ما در تماس باشید.
            </p>
            <div class="mt-8 mx-auto w-24 h-1 rounded-full bg-gradient-to-r from-red-600 to-red-400"></div>
        </div>
    </section>

    {{-- Contact Info --}}
    <section class="relative max-w-5xl mx-auto px-4 -mt-4 pb-16">
        <div class="relative bg-[#181b22] border border-white/5 rounded-2xl overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-red-600/8 rounded-full blur-[80px] pointer-events-none"></div>

            <div class="p-8 sm:p-10">
                <div class="flex items-center gap-3 mb-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold tracking-wider uppercase text-red-400 bg-red-500/10 border border-red-500/20 rounded-full">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                        اطلاعات تماس
                    </span>
                </div>

                @if($contact['available'])
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex flex-col items-start gap-4 bg-white/[0.02] border border-white/5 rounded-xl p-6">
                        <div class="w-11 h-11 rounded-xl bg-red-500/10 border border-red-500/20 flex items-center justify-center">
                            <svg width="20" height="20" class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white mb-1">تلفن تماس</h3>
                            <p class="text-sm text-gray-400" dir="ltr">{{ $contact['phone'] }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col items-start gap-4 bg-white/[0.02] border border-white/5 rounded-xl p-6">
                        <div class="w-11 h-11 rounded-xl bg-red-500/10 border border-red-500/20 flex items-center justify-center">
                            <svg width="20" height="20" class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white mb-1">ایمیل</h3>
                            <p class="text-sm text-gray-400" dir="ltr">{{ $contact['email'] }}</p>
                        </div>
                    </div>

                    <div class="flex flex-col items-start gap-4 bg-white/[0.02] border border-white/5 rounded-xl p-6">
                        <div class="w-11 h-11 rounded-xl bg-red-500/10 border border-red-500/20 flex items-center justify-center">
                            <svg width="20" height="20" class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white mb-1">آدرس</h3>
                            <p class="text-sm text-gray-400 leading-relaxed">{{ $contact['address'] }}</p>
                        </div>
                    </div>
                </div>
                @else
                    <div class="py-12 text-center">
                        <svg class="w-14 h-14 mx-auto text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-4 text-xl font-bold text-white">اطلاعات تماس هنوز از بخش مدیریت تنظیم نشده است.</h3>
                        <p class="mt-2 text-gray-400 max-w-md mx-auto">به‌محض ثبت اطلاعات تماس از بخش مدیریت، این بخش تکمیل می‌شود.</p>
                    </div>
                @endif

                @if(!empty($ownerProfile?->social_links))
                <div class="flex flex-wrap items-center gap-3 mt-8">
                    @foreach($ownerProfile->social_links as $link)
                        <a href="{{ is_array($link) ? ($link['url'] ?? '#') : $link }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-red-600 flex items-center justify-center transition-colors border border-white/10" aria-label="شبکه اجتماعی">
                            <svg width="20" height="20" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-4 4a4 4 0 01-5.656-5.656l1.5-1.5M10.172 13.828a4 4 0 010-5.656l4-4a4 4 0 015.656 5.656l-1.5 1.5"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Contact Content --}}
    @if(!empty($contactContent?->content))
    <section class="relative max-w-5xl mx-auto px-4 pb-16">
        <div class="relative bg-[#181b22] border border-white/5 rounded-2xl overflow-hidden">
            <div class="absolute -top-20 -left-20 w-60 h-60 bg-red-600/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="p-8 sm:p-10">
                <div class="prose prose-invert prose-lg max-w-none text-gray-300 leading-relaxed prose-headings:text-white prose-headings:font-bold prose-strong:text-white prose-a:text-red-400 prose-a:no-underline hover:prose-a:underline">
                    {{ strip_tags($contactContent->content) }}
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Section --}}
    <section class="relative max-w-5xl mx-auto px-4 pb-24">
        <div class="relative bg-gradient-to-br from-red-600/10 via-[#181b22] to-[#181b22] border border-white/5 rounded-2xl overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-red-600/10 rounded-full blur-[150px] pointer-events-none"></div>

            <div class="relative z-10 p-10 sm:p-14 text-center">
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-4">
                    آماده‌ای <span class="text-red-500">شروع کنی؟</span>
                </h3>
                <p class="text-gray-400 mb-8 max-w-lg mx-auto">
                    همین الان ثبت‌نام کن و اولین قدم رو به سمت تغییر بردار.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-3.5 text-sm font-bold tracking-wide text-white bg-red-600 hover:bg-red-500 rounded-xl transition-all duration-300 shadow-lg shadow-red-600/20 hover:shadow-red-500/30 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        ثبت‌نام
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-3.5 text-sm font-bold tracking-wide text-gray-300 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 rounded-xl transition-all duration-300 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        ورود
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
    </div>
</div>
@endsection

@section('footer')
    <x-public.footer variant="minimal" />
@endsection
