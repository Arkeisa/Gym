@extends('layouts.member')

@section('title', 'پرداخت')

@section('content')
<div class="max-w-4xl mx-auto" x-data="checkoutForm()">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">پرداخت</h1>
        <p class="text-gray-600 mt-1">خرید اشتراک خود را تکمیل کنید.</p>
    </div>

    @if($existingSubscription)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center gap-3">
        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <p class="text-sm font-medium text-blue-800">شما در حال حاضر اشتراک این پکیج را دارید.</p>
            <p class="text-xs text-blue-600 mt-0.5">پرداخت مجدد باعث تمدید اشتراک فعلی شما می‌شود.</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Payment Form --}}
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('member.checkout.package.process', $package) }}">
                @csrf
                <input type="hidden" name="discount_code" :value="discountCode">
                <input type="hidden" name="payment_method" :value="paymentMethod">

                {{-- Discount Code --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">کد تخفیف</h2>
                    <div class="flex gap-3">
                        <input type="text" x-model="discountCode" placeholder="کد تخفیف را وارد کنید"
                            class="flex-1 rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="button" @click="applyDiscount()" :disabled="discountLoading"
                            class="px-5 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition disabled:opacity-50 flex-shrink-0">
                            <span x-show="!discountLoading">اعمال</span>
                            <span x-show="discountLoading" class="flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                در حال اعمال...
                            </span>
                        </button>
                    </div>
                    <template x-if="discountError">
                        <p class="text-sm text-red-600 mt-2" x-text="discountError"></p>
                    </template>
                    <template x-if="discountApplied">
                        <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-sm text-green-700 font-medium" x-text="discountMessage"></span>
                        </div>
                    </template>
                </div>

                {{-- Payment Method --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">روش پرداخت</h2>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-4 rounded-xl border-2 transition cursor-pointer"
                            :class="paymentMethod === 'online' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method_display" value="online" x-model="paymentMethod"
                                class="text-indigo-600 focus:ring-indigo-500">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">پرداخت آنلاین</p>
                                    <p class="text-xs text-gray-500">پرداخت از طریق درگاه امن آنلاین</p>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-xl border-2 transition cursor-pointer"
                            :class="paymentMethod === 'wallet' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method_display" value="wallet" x-model="paymentMethod"
                                class="text-indigo-600 focus:ring-indigo-500">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">مانده کیف پول</p>
                                    <p class="text-xs text-gray-500">مانده: {{ formatTomanPlain($walletBalance ?? 0) }}</p>
                                </div>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-xl border-2 transition cursor-pointer"
                            :class="paymentMethod === 'card' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" name="payment_method_display" value="card" x-model="paymentMethod"
                                class="text-indigo-600 focus:ring-indigo-500">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">کارت اعتباری /debit</p>
                                    <p class="text-xs text-gray-500">ویزا، مسترکارت و غیره</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    {{-- Card Details --}}
                    <template x-if="paymentMethod === 'card'">
                        <div class="mt-5 p-4 bg-gray-50 rounded-xl space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">شماره کارت</label>
                                <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19"
                                    class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ انقضا</label>
                                    <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5"
                                        class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">CVV</label>
                                    <input type="text" name="card_cvv" placeholder="123" maxlength="4"
                                        class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Place Order --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                        ثبت سفارش
                    </button>
                    <p class="text-xs text-gray-400 text-center mt-3">با ثبت این سفارش، شما با شرایط و قوانین ما موافقت می‌کنید.</p>
                </div>
            </form>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sticky top-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">خلاصه سفارش</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $package->name }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $package->duration_days }} روز دسترسی</p>
                    </div>
                    @if($package->short_description)
                    <p class="text-xs text-gray-500">{{ $package->short_description }}</p>
                    @endif
                    <hr class="border-gray-100">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">قیمت پکیج</span>
                        <span class="text-gray-900 font-medium" x-text="'{{ formatTomanPlain($package->price) }}'"></span>
                    </div>
                    <template x-if="discountAmount > 0">
                        <div class="flex justify-between text-sm">
                            <span class="text-green-600">تخفیف</span>
                            <span class="text-green-600 font-medium" x-text="'-' + discountAmount.toLocaleString('en-US')"></span>
                        </div>
                    </template>
                    <hr class="border-gray-100">
                    <div class="flex justify-between">
                        <span class="text-gray-900 font-bold">جمع کل</span>
                        <span class="text-indigo-600 font-bold text-lg" x-text="totalPrice.toLocaleString('en-US')"></span>
                    </div>
                </div>

                @if($package->benefits)
                <div class="mt-5 pt-5 border-t border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-900 mb-2">مزایا</h3>
                    <ul class="space-y-2">
                        @foreach($package->benefits as $benefit)
                        <li class="flex items-center gap-2 text-xs text-gray-600">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $benefit }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function checkoutForm() {
    return {
        paymentMethod: 'online',
        discountCode: '{{ old('discount_code', '') }}',
        discountLoading: false,
        discountError: '',
        discountApplied: false,
        discountMessage: '',
        discountAmount: 0,
        basePrice: {{ $package->price }},
        get totalPrice() {
            return Math.max(0, this.basePrice - this.discountAmount);
        },
        async applyDiscount() {
            if (!this.discountCode.trim()) return;
            this.discountLoading = true;
            this.discountError = '';
            this.discountApplied = false;
            this.discountAmount = 0;
            try {
                const response = await fetch('{{ route("member.checkout.package.discount", $package) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: this.discountCode,
                        package_price: this.basePrice
                    })
                });
                const data = await response.json();
                if (data.success) {
                    this.discountApplied = true;
                    this.discountMessage = data.message || 'کد تخفیف با موفقیت اعمال شد!';
                    this.discountAmount = (this.basePrice * (data.discount.percentage / 100));
                } else {
                    this.discountError = data.message || 'کد تخفیف نامعتبر است.';
                }
            } catch (e) {
                this.discountError = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';
            } finally {
                this.discountLoading = false;
            }
        }
    };
}
</script>
@endsection
