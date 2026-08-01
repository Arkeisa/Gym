@extends('layouts.member')

@section('title', 'سبد خرید')

@section('content')

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16" x-data="cartPage()">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-red-400 transition-colors">خانه</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400 font-medium">سبد خرید</span>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">سبد خرید</h1>
        <p class="text-sm text-gray-400 mt-1.5">پکیج‌های انتخابی خود را بررسی و خریداری کنید.</p>
    </div>

    @if(empty($items))
        {{-- Empty Cart --}}
        <div class="bg-[#181b22] rounded-3xl border border-white/5 p-12 text-center">
            <div class="w-20 h-20 rounded-full bg-white/5 flex items-center justify-center mx-auto mb-6 border border-white/5">
                <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">سبد خرید شما خالی است</h3>
            <p class="text-sm text-gray-400 mb-6 max-w-sm mx-auto">پکیج‌های آموزشی مورد نظر خود را اضافه کنید تا خریداری کنید.</p>
            <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                مشاهده پکیج‌ها
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Cart Items --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($items as $item)
                    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-5 flex items-center gap-5 group hover:border-white/10 transition-all"
                         x-data="{ removing: false }"
                         x-show="!removing"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0 translate-x-4">

                        {{-- Thumbnail --}}
                        <div class="w-20 h-20 sm:w-24 sm:h-20 rounded-xl overflow-hidden bg-white/5 flex-shrink-0 border border-white/5">
                            @if($item['thumbnail_path'] ?? null)
                                <img src="{{ asset('uploads/' . $item['thumbnail_path']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-red-500/10 to-red-700/10">
                                    <svg class="w-8 h-8 text-red-400/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-white text-sm sm:text-base truncate">{{ $item['name'] }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $item['duration_days'] }} روز دسترسی</p>
                            @if($item['short_description'] ?? null)
                                <p class="text-xs text-gray-500 mt-1 line-clamp-1 hidden sm:block">{{ $item['short_description'] }}</p>
                            @endif
                        </div>

                        {{-- Price + Remove --}}
                        <div class="flex flex-col items-end gap-2 flex-shrink-0">
                            <span class="text-sm sm:text-base font-bold text-white">{{ formatToman($item['price']) }}</span>
                            <form method="POST" action="{{ route('member.cart.remove', $item['package_id']) }}" x-ref="removeForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-[#252830] border border-white/10 text-xs text-gray-400 hover:bg-red-500/10 hover:border-red-500/30 hover:text-red-400 transition-all flex items-center gap-1.5"
                                        aria-label="حذف از سبد خرید">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                {{-- Clear Cart --}}
                <div class="flex justify-between items-center pt-2">
                    <a href="{{ route('packages.index') }}" class="text-sm text-gray-400 hover:text-red-400 transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        ادامه خرید
                    </a>
                    <button @click="clearCart()" class="text-sm text-gray-500 hover:text-red-400 transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        خالی کردن سبد
                    </button>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6 sticky top-6">
                    <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        خلاصه سفارش
                    </h2>

                    {{-- Discount Code --}}
                    <div class="mb-5">
                        @if($totals['discount_code'] ?? null)
                            <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-lg">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-sm text-emerald-400 font-medium truncate">کد تخفیف {{ $appliedDiscount->code }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('member.cart.discount.remove') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-gray-400 hover:text-red-400 transition-colors flex-shrink-0">حذف</button>
                                    </form>
                                </div>
                                <p class="text-xs text-emerald-400/70 mt-1">{{ $appliedDiscount->percentage }}٪ تخفیف اعمال شد</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('member.cart.discount') }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="code" value="{{ old('code', '') }}"
                                    placeholder="کد تخفیف"
                                    class="flex-1 rounded-xl bg-white/5 border border-white/10 text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-1 focus:ring-red-500/30 transition-all text-white placeholder-gray-500 min-w-0"
                                    aria-label="کد تخفیف">
                                <button type="submit"
                                    class="px-4 py-2.5 bg-white/5 text-white text-sm font-medium rounded-xl hover:bg-white/10 transition flex-shrink-0">
                                    اعمال
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="space-y-3 mb-5">
                        @foreach($items as $item)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-400 truncate flex-1 mr-2">{{ $item['name'] }}</span>
                                <span class="text-white font-medium flex-shrink-0">{{ formatTomanPlain($item['price']) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/5 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">تعداد پکیج</span>
                            <span class="text-white font-medium">{{ persianNumber(count($items)) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">جمع کل</span>
                            <span class="text-white font-medium">{{ formatToman($totals['subtotal']) }}</span>
                        </div>
                        @if(($totals['discount_amount'] ?? 0) > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-emerald-400">تخفیف</span>
                                <span class="text-emerald-400 font-medium">-{{ formatToman($totals['discount_amount']) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-400 text-sm">مبلغ قابل پرداخت</span>
                            <span class="text-white font-bold text-xl">{{ formatToman($totals['final_total']) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('member.checkout.show') }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-500 transition-all shadow-lg shadow-red-600/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        ادامه و پرداخت
                    </a>

                    <p class="text-[11px] text-gray-600 text-center mt-3">با ثبت این سفارش، شما با شرایط و قوانین ما موافقت می‌کنید.</p>
                </div>
            </div>
        </div>
    @endif

</section>

@endsection

@push('scripts')
<script>
function cartPage() {
    return {
        removeFromCart(packageId) {
            if (!confirm('آیا از حذف این پکیج از سبد خرید اطمینان دارید؟')) return;

            fetch('{{ route("member.cart.remove", ["package" => "__PACKAGE_ID__"]) }}'.replace('__PACKAGE_ID__', packageId), {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                }
            });
        },
        clearCart() {
            if (!confirm('آیا از خالی کردن سبد خرید اطمینان دارید؟')) return;

            fetch('{{ route("member.cart.clear") }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                }
            });
        }
    };
}
</script>
@endpush
