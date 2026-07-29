@extends('layouts.member')

@section('title', 'تکمیل پروفایل')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">تکمیل پروفایل</h1>
        <p class="text-gray-400 mt-1">برای استفاده از تمام امکانات باشگاه، لطفاً اطلاعات پروفایل خود را تکمیل کنید.</p>
    </div>

    @if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4 text-sm text-emerald-400">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 text-sm text-red-400">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('member.onboarding.submit') }}" class="bg-[#181b22] rounded-2xl border border-white/5 overflow-hidden">
        @csrf
        @method('PUT')

        <div class="px-6 py-5 space-y-5">
            <div>
                <label for="birth_date" class="block text-sm font-medium text-gray-300">تاریخ تولد <span class="text-red-400">*</span></label>
                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $profile->birth_date ?? '') }}" required
                    class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('birth_date') border-red-500/50 @enderror">
                @error('birth_date')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="gender" class="block text-sm font-medium text-gray-300">جنسیت <span class="text-red-400">*</span></label>
                <select id="gender" name="gender" required class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('gender') border-red-500/50 @enderror">
                    <option value="">انتخاب کنید...</option>
                    <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>مرد</option>
                    <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>زن</option>
                </select>
                @error('gender')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="height" class="block text-sm font-medium text-gray-300">قد (سانتی‌متر) <span class="text-red-400">*</span></label>
                    <input type="number" id="height" name="height" min="0" max="300" step="0.1" value="{{ old('height', $profile->height ?? '') }}" required
                        class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('height') border-red-500/50 @enderror">
                    @error('height')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="current_weight" class="block text-sm font-medium text-gray-300">وزن فعلی (کیلوگرم) <span class="text-red-400">*</span></label>
                    <input type="number" id="current_weight" name="current_weight" min="0" max="500" step="0.1" value="{{ old('current_weight', $profile->current_weight ?? '') }}" required
                        class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('current_weight') border-red-500/50 @enderror">
                    @error('current_weight')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="fitness_goal" class="block text-sm font-medium text-gray-300">هدف تناسب اندام <span class="text-red-400">*</span></label>
                <input type="text" id="fitness_goal" name="fitness_goal" value="{{ old('fitness_goal', $profile->fitness_goal ?? '') }}" placeholder="مثلاً: کاهش وزن، عضله‌سازی" required
                    class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('fitness_goal') border-red-500/50 @enderror">
                @error('fitness_goal')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="experience_level" class="block text-sm font-medium text-gray-300">سطح تجربه <span class="text-red-400">*</span></label>
                <select id="experience_level" name="experience_level" required class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('experience_level') border-red-500/50 @enderror">
                    <option value="">انتخاب کنید...</option>
                    <option value="beginner" {{ old('experience_level', $profile->experience_level ?? '') == 'beginner' ? 'selected' : '' }}>مبتدی</option>
                    <option value="intermediate" {{ old('experience_level', $profile->experience_level ?? '') == 'intermediate' ? 'selected' : '' }}>متوسط</option>
                    <option value="advanced" {{ old('experience_level', $profile->experience_level ?? '') == 'advanced' ? 'selected' : '' }}>پیشرفته</option>
                </select>
                @error('experience_level')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="bio" class="block text-sm font-medium text-gray-300">بیوگرافی (اختیاری)</label>
                <textarea id="bio" name="bio" rows="4" placeholder="درباره خودتان بگویید..."
                    class="mt-1 block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('bio') border-red-500/50 @enderror">{{ old('bio', $profile->bio ?? '') }}</textarea>
                @error('bio')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="px-6 py-4 bg-white/[0.03] border-t border-white/5 flex items-center justify-end gap-3">
            <a href="{{ route('member.dashboard') }}" class="px-5 py-2.5 text-sm font-medium text-gray-400 hover:text-white transition-colors">انصراف</a>
            <button type="submit" class="px-5 py-2.5 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition shadow-lg shadow-red-600/25">تکمیل پروفایل</button>
        </div>
    </form>
</div>
@endsection
