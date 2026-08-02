@extends('layouts.app')

@section('title', 'ثبت‌نام - باشگاه قدرت')

@section('content')
<div class="relative min-h-[75vh] flex items-center justify-center py-12 px-4 overflow-hidden">
    <x-public.ambient variant="premium" />

    <div class="relative w-full max-w-lg z-10">
        <x-auth-header icon="register" title="ثبت‌نام" subtitle="حساب کاربری بسازید و از خدمات ما استفاده کنید." />

        <div class="gym-glass-panel rounded-2xl p-8">
            <x-validation-errors />

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="block text-gray-300 font-bold mb-2 text-base">نام</label>
                        <input type="text" name="name" value="{{ old('name') }}" required autocomplete="given-name"
                            class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                            placeholder="نام">
                    </div>
                    <div>
                        <label class="block text-gray-300 font-bold mb-2 text-base">نام خانوادگی</label>
                        <input type="text" name="lastname" value="{{ old('lastname') }}" required autocomplete="family-name"
                            class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                            placeholder="نام خانوادگی">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">ایمیل</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="example@email.com">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">شماره تلفن</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="09123456789" maxlength="11" pattern="[0-9]{11}">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">رمز عبور</label>
                    <input type="password" name="password" required autocomplete="new-password"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="حداقل ۶ کاراکتر">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2 text-base">تکرار رمز عبور</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="رمز عبور را دوباره وارد کنید">
                </div>

                <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-600/25 transition-all duration-200 text-lg cursor-pointer">
                    ثبت‌نام
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-400 text-base">
                    قبلاً ثبت‌نام کردید؟
                    <a href="/login" class="text-red-400 font-black hover:text-red-300 transition">وارد شوید</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
