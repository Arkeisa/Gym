@extends('layouts.app')

@section('title', 'ورود - باشگاه قدرت')

@push('scripts')
    <script defer src="{{ mix('js/homepage.js') }}"></script>
@endpush

@section('content')
<div class="relative min-h-[75vh] flex items-center justify-center py-12 px-4 overflow-hidden">
    <x-public.ambient variant="premium" />

    <div class="relative w-full max-w-lg z-10">
        <x-auth-header icon="login" title="ورود به حساب" subtitle="خوش آمدید! لطفاً وارد حساب خود شوید." />

        <div class="bg-[#181b22] border border-white/5 rounded-2xl shadow-2xl p-8">
            <x-validation-errors />

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-5">
                    <label for="login-email" class="block text-gray-300 font-bold mb-2 text-base">ایمیل</label>
                    <input type="email" id="login-email" name="email" value="{{ old('email') }}" required
                        autocomplete="username" autocapitalize="none" spellcheck="false"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="example@email.com" autofocus>
                </div>

                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <label for="login-password" class="block text-gray-300 font-bold text-base">رمز عبور</label>
                        <a href="{{ route('password.request') }}" class="text-sm text-red-400 font-bold hover:text-red-300 transition">رمز عبور خود را فراموش کرده‌اید؟</a>
                    </div>
                    <input type="password" id="login-password" name="password" required autocomplete="current-password"
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="رمز عبور خود را وارد کنید">
                </div>

                <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-600/25 transition-all duration-200 text-lg cursor-pointer">
                    ورود
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-400 text-base">
                    حساب ندارید؟
                    <a href="/register" class="text-red-400 font-black hover:text-red-300 transition">ثبت‌نام کنید</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
