@extends('layouts.member')

@section('title', 'پرداخت موفق')

@section('content')
<section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16">
    <div class="bg-[#181b22] rounded-3xl border border-white/5 p-8 sm:p-12 text-center">
        <div class="w-20 h-20 rounded-full bg-emerald-500/15 flex items-center justify-center mx-auto mb-6 border border-emerald-500/20">
            <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <h1 class="text-2xl sm:text-3xl font-black text-white mb-3">پرداخت شما با موفقیت انجام شد.</h1>
        <p class="text-gray-400 mb-6 max-w-md mx-auto">
            دسترسی پکیج برای شما فعال شد و اکنون می‌توانید ویدیوهای دوره را مشاهده کنید.
        </p>

        @if($order)
        <div class="bg-white/5 rounded-2xl p-5 mb-8 text-right">
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <span class="text-gray-500">شماره سفارش</span>
                    <p class="text-white font-medium mt-0.5">{{ $order->id }}</p>
                </div>
                <div>
                    <span class="text-gray-500">مبلغ پرداخت شده</span>
                    <p class="text-emerald-400 font-bold mt-0.5">{{ number_format((float)$order->final_total, 0) }} تومان</p>
                </div>
                @if($order->payments()->exists())
                @php $paidPayment = $order->payments()->where('status', 'paid')->latest()->first(); @endphp
                @if($paidPayment && $paidPayment->provider_transaction_id)
                <div class="col-span-2">
                    <span class="text-gray-500">شناسه تراکنش</span>
                    <p class="text-gray-300 font-mono text-xs mt-0.5" dir="ltr">{{ $paidPayment->provider_transaction_id }}</p>
                </div>
                @endif
                @endif
                <div class="col-span-2">
                    <span class="text-gray-500">پکیج‌های خریداری شده</span>
                    <ul class="mt-1 space-y-1">
                        @foreach($order->items as $item)
                        <li class="text-white font-medium text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $item->package_name ?: $item->title }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('packages.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                مشاهده پکیج
            </a>
            <a href="{{ route('videos.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white/5 border border-white/10 text-white font-medium hover:bg-white/10 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                شروع مشاهده ویدیوها
            </a>
            <a href="{{ route('member.dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white/5 text-gray-300 font-medium hover:bg-white/10 transition-colors border border-white/5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                بازگشت به داشبورد
            </a>
        </div>
        @else
        <p class="text-gray-500 mb-6">اطلاعات سفارش یافت نشد.</p>
        <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
            بازگشت به داشبورد
        </a>
        @endif
    </div>
</section>
@endsection
