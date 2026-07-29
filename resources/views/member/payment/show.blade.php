@extends('layouts.member')

@section('title', 'صفحه پرداخت')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16">
    <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-red-400 transition-colors">خانه</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('member.cart.index') }}" class="hover:text-red-400 transition-colors">سبد خرید</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-white font-medium">صفحه پرداخت</span>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">صفحه پرداخت</h1>
        <p class="text-sm text-gray-400 mt-1.5">اتصال به درگاه پرداخت در مرحله بعد انجام می‌شود.</p>
    </div>

    @if(empty($items))
        <div class="bg-[#181b22] rounded-3xl border border-white/5 p-12 text-center">
            <h3 class="text-lg font-bold text-white mb-2">سبد خرید شما خالی است</h3>
            <p class="text-sm text-gray-400 mb-6">هیچ پکیجی برای پرداخت وجود ندارد.</p>
            <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                مشاهده پکیج‌ها
            </a>
        </div>
    @else
        <div class="bg-[#181b22] rounded-3xl border border-white/5 p-6 mb-6">
            <h2 class="text-lg font-bold text-white mb-4">خلاصه سفارش</h2>
            <div class="space-y-3 mb-5">
                @foreach($items as $item)
                    <div class="flex justify-between items-center text-sm py-2 border-b border-white/5 last:border-0">
                        <div class="flex items-center gap-3">
                            <span class="text-gray-400">{{ $item['name'] }}</span>
                        </div>
                        <span class="text-white font-medium">{{ number_format($item['price'], 0) }} تومان</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-white/10 pt-4">
                <div class="flex justify-between">
                    <span class="text-gray-400 text-sm">تعداد پکیج‌ها</span>
                    <span class="text-white font-medium">{{ $count }}</span>
                </div>
                <div class="flex justify-between mt-2">
                    <span class="text-white font-bold">جمع کل</span>
                    <span class="text-red-400 font-bold text-xl">{{ number_format($subtotal, 0) }} <span class="text-xs font-medium text-gray-500">تومان</span></span>
                </div>
            </div>
        </div>

        <div class="bg-[#181b22] rounded-3xl border border-white/5 p-8 text-center">
            <div class="w-16 h-16 rounded-full bg-yellow-500/10 flex items-center justify-center mx-auto mb-4 border border-yellow-500/20">
                <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">اتصال به درگاه پرداخت</h2>
            <p class="text-gray-400 mb-6 max-w-md mx-auto">اتصال به درگاه پرداخت در مرحله بعد انجام می‌شود. این صفحه صرفاً برای تأیید صحت مسیر پرداخت ایجاد شده است.</p>
            <div class="flex items-center justify-center gap-4">
                <a href="{{ route('member.checkout.show') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                    بازگشت به پرداخت
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm font-medium hover:bg-white/10 transition-colors">
                    بازگشت به خانه
                </a>
            </div>
        </div>
    @endif
</section>
@endsection
