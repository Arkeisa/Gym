@extends('layouts.app')

@section('title', 'بازنشانی رمز عبور - باشگاه قدرت')

@section('content')
<div class="relative min-h-[75vh] flex items-center justify-center py-12 px-4 overflow-hidden">
    <x-public.ambient variant="premium" />

    <div class="relative w-full max-w-lg z-10">
        <x-auth-header icon="reset" title="بازنشانی رمز عبور" subtitle="رمز عبور جدید خود را وارد کنید." />

        <div class="gym-glass-panel rounded-2xl p-8">
            <x-validation-errors />

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">ایمیل</label>
                    <input type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="example@email.com">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">رمز عبور جدید</label>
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
                    بازنشانی رمز عبور
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-400 text-base">
                    <a href="/login" class="text-red-400 font-black hover:text-red-300 transition">بازگشت به صفحه ورود</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
