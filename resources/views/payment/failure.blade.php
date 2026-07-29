@extends('gym.layouts.app')

@section('title', 'پرداخت ناموفق')

@section('content')
<section class="pt-32 pb-24">
    <div class="max-w-lg mx-auto px-4 text-center">
        <div class="w-20 h-20 rounded-full bg-red-500/15 flex items-center justify-center mx-auto mb-6 border border-red-500/20">
            <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
        <h1 class="text-3xl font-black text-white mb-4">پرداخت ناموفق</h1>
        <p class="text-gray-400 mb-2">{{ $message ?? 'پرداخت با خطا مواجه شد.' }}</p>
        <p class="text-gray-500 text-sm mb-8">در صورت کسر وجه، مبلغ تا ۷۲ ساعت به حساب شما بازگردانده می‌شود.</p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ route('member.cart.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                تلاش مجدد
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/5 text-gray-300 font-bold hover:bg-white/10 transition-all border border-white/10">
                بازگشت به خانه
            </a>
        </div>
    </div>
</section>
@endsection
