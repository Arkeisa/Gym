@extends('layouts.app')

@section('title', 'ثبت‌نام - باشگاه قدرت')

@section('content')
<div class="relative min-h-[75vh] flex items-center justify-center py-12 px-4 overflow-hidden">
    {{-- Subtle grid pattern overlay --}}
    <div class="absolute inset-0 opacity-[0.03]" style="background-image:url('data:image/svg+xml,<svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%23ffffff&quot; fill-opacity=&quot;1&quot;><path d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/></g></g></svg>');"></div>

    {{-- Red glow decorative element --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] rounded-full bg-red-600/10 blur-[120px] pointer-events-none"></div>

    <div class="relative w-full max-w-lg z-10">
        <x-auth-header icon="register" title="ثبت‌نام" subtitle="حساب کاربری بسازید و از خدمات ما استفاده کنید." />

        <div class="bg-[#181b22] border border-white/5 rounded-2xl shadow-2xl p-8">
            <x-validation-errors />

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="block text-gray-300 font-bold mb-2 text-base">نام</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                            placeholder="نام">
                    </div>
                    <div>
                        <label class="block text-gray-300 font-bold mb-2 text-base">نام خانوادگی</label>
                        <input type="text" name="lastname" value="{{ old('lastname') }}" required
                            class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                            placeholder="نام خانوادگی">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">ایمیل</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="example@email.com">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">شماره تلفن</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="09123456789" maxlength="11" pattern="[0-9]{11}">
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 font-bold mb-2 text-base">رمز عبور</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 bg-[#111318] border border-white/10 rounded-xl text-white placeholder-gray-500 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 outline-none transition-all duration-200"
                        placeholder="حداقل ۶ کاراکتر">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2 text-base">تکرار رمز عبور</label>
                    <input type="password" name="password_confirmation" required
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
