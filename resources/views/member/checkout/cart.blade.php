@extends('layouts.member')

@section('title', 'پرداخت سبد خرید')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-16" x-data="cartCheckoutForm()">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-red-400 transition-colors">خانه</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('member.cart.index') }}" class="hover:text-red-400 transition-colors">سبد خرید</a>
        <svg class="w-3.5 h-3.5 rotate-180 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-white font-medium">پرداخت</span>
    </nav>

    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">تکمیل خرید</h1>
        <p class="text-sm text-gray-400 mt-1.5">اطلاعات پرداخت خود را تکمیل کنید.</p>
    </div>

    @if(session('error'))
    <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6 text-sm text-red-400">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Payment Form --}}
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('member.checkout.process') }}" @submit.prevent="submitForm">
                @csrf
                <input type="hidden" name="discount_code" :value="discountCode">
                <input type="hidden" name="payment_method" :value="paymentMethod">

                {{-- Discount Code --}}
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        کد تخفیف
                    </h2>
                    <div class="flex gap-3">
                        <input type="text" x-model="discountCode" placeholder="کد تخفیف را وارد کنید"
                            class="flex-1 rounded-xl bg-white/5 border border-white/10 text-sm px-4 py-2.5 border focus:border-red-500/50 focus:ring-1 focus:ring-red-500/30 transition-all text-white placeholder-gray-500"
                            aria-label="کد تخفیف">
                        <button type="button" @click="applyDiscount()" :disabled="discountLoading"
                            class="px-5 py-2.5 bg-white/5 text-white text-sm font-medium rounded-xl hover:bg-white/10 transition disabled:opacity-50 flex-shrink-0">
                            <span x-show="!discountLoading">اعمال</span>
                            <span x-show="discountLoading" class="flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                در حال اعمال...
                            </span>
                        </button>
                    </div>
                    <template x-if="discountError">
                        <p class="text-sm text-red-400 mt-2" x-text="discountError"></p>
                    </template>
                    <template x-if="discountApplied">
                        <div class="mt-3 p-3 bg-emerald-500/10 border border-emerald-500/20 rounded-lg flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="w-5 h-5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-emerald-400 font-medium truncate" x-text="discountMessage"></span>
                            </div>
                            <button type="button" @click="removeDiscount()" class="text-xs text-gray-400 hover:text-red-400 transition-colors flex-shrink-0">حذف</button>
                        </div>
                    </template>
                </div>

                {{-- Payment Method --}}
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        روش پرداخت
                    </h2>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-4 rounded-xl border-2 transition cursor-pointer"
                            :class="paymentMethod === 'online' ? 'border-red-500 bg-red-500/10' : 'border-white/5 hover:border-white/10'">
                            <input type="radio" name="payment_method_display" value="online" x-model="paymentMethod"
                                class="w-4 h-4 text-red-500 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-[#181b22] border-white/10 bg-white/5">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <div>
                                    <p class="text-sm font-semibold text-white">پرداخت آنلاین</p>
                                    <p class="text-xs text-gray-500">پرداخت از طریق درگاه امن آنلاین</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Place Order --}}
                <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
                    <button type="submit" :disabled="loading"
                        class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-emerald-600/20 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <span x-show="!loading">پرداخت {{ formatToman($totals['final_total']) }}</span>
                        <span x-show="loading" class="flex items-center gap-2">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            در حال اتصال به درگاه...
                        </span>
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-3">با ثبت این سفارش، شما با شرایط و قوانین ما موافقت می‌کنید.</p>
                </div>
            </form>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6 sticky top-6">
                <h2 class="text-base font-bold text-white mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    خلاصه سفارش
                </h2>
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
                        <span class="text-gray-400">مجموع پکیج‌ها</span>
                        <span class="text-white font-medium" x-text="baseSubtotal.toLocaleString()"></span>
                    </div>
                    <template x-if="discountAmount > 0">
                        <div class="flex justify-between text-sm">
                            <span class="text-emerald-400">تخفیف</span>
                            <span class="text-emerald-400 font-medium" x-text="'-' + discountAmount.toLocaleString()"></span>
                        </div>
                    </template>
                    <div class="border-t border-white/5 pt-2">
                        <div class="flex justify-between">
                            <span class="text-white font-bold">جمع کل</span>
                            <span class="text-red-400 font-bold text-lg" x-text="totalPrice.toLocaleString()"></span>
                        </div>
                    </div>
                </div>

                @if($items[0]['benefits'] ?? null)
                <div class="mt-5 pt-5 border-t border-white/5">
                    <h3 class="text-sm font-semibold text-white mb-2">مزایای پکیج‌ها</h3>
                    <ul class="space-y-2">
                        @foreach($items as $item)
                            @foreach($item['benefits'] ?? [] as $benefit)
                            <li class="flex items-center gap-2 text-xs text-gray-400">
                                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ $benefit }}
                            </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function cartCheckoutForm() {
    return {
        loading: false,
        paymentMethod: 'online',
        discountCode: '{{ ($totals['discount_code'] ?? null) ?: old('discount_code', '') }}',
        discountLoading: false,
        discountError: '',
        discountApplied: {{ ($totals['discount_code'] ?? null) ? 'true' : 'false' }},
        discountMessage: '{{ ($totals['discount_code'] ?? null) ? 'کد تخفیف ' . $totals['discount_code'] . ' اعمال شد.' : '' }}',
        discountAmount: {{ $totals['discount_amount'] ?? 0 }},
        baseSubtotal: {{ $subtotal }},
        get totalPrice() {
            return Math.max(0, this.baseSubtotal - this.discountAmount);
        },
        async applyDiscount() {
            if (!this.discountCode.trim()) return;
            this.discountLoading = true;
            this.discountError = '';
            this.discountApplied = false;
            this.discountAmount = 0;
            try {
                const response = await fetch('{{ route("member.cart.discount") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: this.discountCode,
                        package_price: this.baseSubtotal
                    })
                });
                const data = await response.json();
                if (data.success) {
                    this.discountApplied = true;
                    this.discountMessage = data.message || 'کد تخفیف با موفقیت اعمال شد!';
                    this.discountAmount = data.totals ? data.totals.discount_amount : (this.baseSubtotal * (data.discount.percentage / 100));
                } else {
                    this.discountError = data.message || 'کد تخفیف نامعتبر است.';
                }
            } catch (e) {
                this.discountError = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';
            } finally {
                this.discountLoading = false;
            }
        },
        async removeDiscount() {
            try {
                const response = await fetch('{{ route("member.cart.discount.remove") }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    this.discountApplied = false;
                    this.discountMessage = '';
                    this.discountError = '';
                    this.discountAmount = 0;
                    this.discountCode = '';
                }
            } catch (e) {
                this.discountError = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';
            }
        },
        submitForm() {
            this.loading = true;
            this.$el.submit();
        }
    };
}
</script>
@endpush
