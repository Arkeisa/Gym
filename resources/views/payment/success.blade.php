@extends('gym.layouts.app')

@section('title', 'پرداخت موفق')

@section('content')
<section class="pt-32 pb-24">
    <div class="max-w-lg mx-auto px-4 text-center">
        <div class="w-20 h-20 rounded-full bg-emerald-500/15 flex items-center justify-center mx-auto mb-6 border border-emerald-500/20">
            <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h1 class="text-3xl font-black text-white mb-4">پرداخت با موفقیت انجام شد</h1>
        <p class="text-gray-400 mb-8">اشتراک شما فعال شد. اکنون می‌توانید تمرین خود را شروع کنید.</p>
        <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
            رفتن به داشبورد
        </a>
    </div>
</section>
@endsection
