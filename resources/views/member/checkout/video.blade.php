@extends('layouts.member')

@section('title', 'خرید ویدیو')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">خرید ویدیو</h1>
        <p class="text-gray-600 mt-1">خرید خود را تکمیل کنید.</p>
    </div>

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="{{ route('member.checkout.video.process', $video) }}">
                @csrf

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">تأیید و تکمیل خرید</h2>
                    <p class="text-sm text-gray-600 mb-4">شما در حال خرید ویدیوی زیر هستید:</p>

                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl mb-4">
                        @if($video->thumbnail_url)
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}"
                                 class="w-20 h-14 rounded-lg object-cover flex-shrink-0">
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $video->title }}</p>
                            @if($video->formatted_duration)
                                <p class="text-xs text-gray-500 mt-0.5">{{ $video->formatted_duration }}</p>
                            @endif
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                        تکمیل خرید
                    </button>
                    <p class="text-xs text-gray-400 text-center mt-3">با ثبت این سفارش، شما با شرایط و قوانین ما موافقت می‌کنید.</p>
                </div>
            </form>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sticky top-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">خلاصه سفارش</h2>
                <div class="space-y-3">
                    <p class="text-sm font-semibold text-gray-900">{{ $video->title }}</p>
                    <hr class="border-gray-100">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">قیمت ویدیو</span>
                        <span class="text-gray-900 font-medium">{{ formatToman($video->price) }}</span>
                    </div>
                    <hr class="border-gray-100">
                    <div class="flex justify-between">
                        <span class="text-gray-900 font-bold">جمع کل</span>
                        <span class="text-indigo-600 font-bold text-lg">{{ formatToman($video->price) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
