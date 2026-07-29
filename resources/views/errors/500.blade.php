@extends('gym.layouts.app')

@section('title', 'خطای داخلی سرور')

@section('content')
<section class="min-h-screen flex items-center justify-center px-4" style="background: #111214;">
    <div class="text-center max-w-lg">
        <div class="text-8xl font-black text-red-600/20 mb-6">500</div>
        <div class="w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: #181b22;">
            <svg class="w-10 h-10 text-red-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-white mb-3">خطای داخلی سرور</h1>
        <p class="text-gray-400 mb-8 leading-relaxed">متأسفانه مشکلی در سرور به وجود آمده است. لطفاً چند دقیقه بعد دوباره تلاش کنید.</p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                صفحه اصلی
            </a>
        </div>
    </div>
</section>
@endsection
