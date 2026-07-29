@extends('gym.layouts.app')

@section('title', 'دسترسی غیرمجاز')

@section('content')
<section class="min-h-screen flex items-center justify-center px-4" style="background: #111214;">
    <div class="text-center max-w-lg">
        <div class="text-8xl font-black text-red-600/20 mb-6">403</div>
        <div class="w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: #181b22;">
            <svg class="w-10 h-10 text-red-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-white mb-3">شما به این بخش دسترسی ندارید</h1>
        <p class="text-gray-400 mb-8 leading-relaxed">برای دسترسی به این صفحه نیاز به مجوزهای ویژه دارید. لطفاً با مدیر سیستم تماس بگیرید.</p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                صفحه اصلی
            </a>
            <button onclick="history.back()" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-gray-400 hover:text-white transition-colors" style="background: #181b22;">
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                بازگشت
            </button>
        </div>
    </div>
</section>
@endsection
