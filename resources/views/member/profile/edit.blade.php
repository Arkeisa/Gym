@extends('layouts.member')

@section('title', 'ویرایش پروفایل ورزشی')

@section('content')
{{-- Page Background --}}
<div class="profile-page-bg min-h-[calc(100vh-4rem)] -mx-4 sm:-mx-6 lg:-mx-8 -my-6 px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    {{-- Page Header --}}
    <div class="max-w-6xl mx-auto mb-6 sm:mb-8">
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('member.dashboard') }}" class="hover:text-red-400 transition-colors">داشبورد</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span class="text-white font-medium">پروفایل</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-white">ویرایش پروفایل ورزشی</h1>
        <p class="text-gray-400 mt-1.5 text-sm sm:text-base">اطلاعات شخصی و ورزشی خود را به‌روز نگه دارید تا تجربه دقیق‌تری دریافت کنید.</p>
    </div>

    {{-- Main Grid: Sidebar + Form --}}
    <div class="max-w-6xl mx-auto flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">

        {{-- ============================================ --}}
        {{-- LEFT SIDEBAR (RTL: Right) — Profile Summary --}}
        {{-- ============================================ --}}
        <aside class="w-full lg:w-80 xl:w-[340px] shrink-0" x-data="profileSidebar()" x-init="init()">
            <div class="profile-sidebar-card bg-[#181b22] rounded-2xl border border-white/5 overflow-hidden sticky top-24">

                {{-- Avatar Section --}}
                <div class="profile-sidebar-header px-6 pt-6 pb-4 text-center">
                    <div class="relative inline-block mb-4">
                        <img :src="avatarSrc" alt="آواتار پروفایل" class="w-24 h-24 rounded-full object-cover border-4 border-[#181b22] shadow-lg" id="sidebarAvatar">
                        <button type="button" @click="$refs.avatarFileInput.click()" class="absolute bottom-0 left-0 w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2" aria-label="تغییر عکس پروفایل">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </button>
                        <input type="file" x-ref="avatarFileInput" accept="image/jpeg,image/png,image/gif" class="hidden" @change="previewAvatar($event)">
                    </div>

                    {{-- Upload Progress --}}
                    <div x-show="uploading" x-cloak class="mb-3">
                        <div class="w-full bg-white/10 rounded-full h-1.5">
                            <div class="bg-red-600 h-1.5 rounded-full transition-all duration-300" :style="'width:' + uploadProgress + '%'"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">در حال آپلود...</p>
                    </div>

                    {{-- Pending Selection Actions --}}
                    <div x-show="hasPendingSelection && !uploading" x-cloak class="flex items-center justify-center gap-2 mb-3">
                        <button type="button" @click="submitAvatar()" class="text-xs font-medium text-white bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-red-500">آپلود عکس</button>
                        <button type="button" @click="cancelAvatarSelection()" class="text-xs font-medium text-gray-400 hover:text-white px-3 py-1.5 rounded-lg hover:bg-white/5 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-400">انصراف</button>
                    </div>

                    <h3 class="text-base font-bold text-white">{{ $user->display_name }}</h3>
                    <p class="text-sm text-gray-400 mt-0.5">{{ $user->email }}</p>
                </div>

                {{-- Profile Info --}}
                <div class="px-6 pb-6 pt-2 border-t border-white/5">
                    <div class="space-y-3 mt-4">
                        @if($user->athlete_name)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></span>
                            <div>
                                <span class="text-gray-500 text-xs block">نام ورزشی</span>
                                <span class="text-white font-medium">{{ $user->athlete_name }}</span>
                            </div>
                        </div>
                        @endif

                        @if($profile->fitness_goal)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></span>
                            <div>
                                <span class="text-gray-500 text-xs block">هدف تمرینی</span>
                                <span class="text-white font-medium">{{ $profile->fitness_goal }}</span>
                            </div>
                        </div>
                        @endif

                        @if($profile->experience_level)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></span>
                            <div>
                                <span class="text-gray-500 text-xs block">سطح تجربه</span>
                                <span class="text-white font-medium">{{ ['beginner' => 'مبتدی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'][$profile->experience_level] ?? $profile->experience_level }}</span>
                            </div>
                        </div>
                        @endif

                        @if($profile->current_weight)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg></span>
                            <div>
                                <span class="text-gray-500 text-xs block">وزن فعلی</span>
                                <span class="text-white font-medium">{{ $profile->current_weight }} کیلوگرم</span>
                            </div>
                        </div>
                        @endif

                        @if($profile->birth_date)
                        <div class="flex items-center gap-3 text-sm">
                            <span class="w-8 h-8 rounded-lg bg-rose-500/10 flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                            <div>
                                <span class="text-gray-500 text-xs block">تاریخ تولد</span>
                                <span class="text-white font-medium" dir="ltr">{{ \Morilog\Jalali\Jalalian::fromCarbon($profile->birth_date)->format('Y/m/d') }}</span>
                            </div>
                        </div>
                        @endif

                        @if($profile->bio)
                        <div class="mt-3 pt-3 border-t border-white/5">
                            <p class="text-xs text-gray-500 mb-1">درباره ورزشکار</p>
                            <p class="text-sm text-gray-400 leading-relaxed line-clamp-3">{{ $profile->bio }}</p>
                        </div>
                        @endif
                    </div>

                    {{-- Quick Stats Row --}}
                    <div class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-white/5">
                        @if($profile->height)
                        <div class="text-center p-2 rounded-xl bg-white/[0.03]">
                            <span class="text-lg font-bold text-white block">{{ $profile->height }}</span>
                            <span class="text-xs text-gray-500">سانتی‌متر</span>
                        </div>
                        @endif
                        @if($profile->current_weight)
                        <div class="text-center p-2 rounded-xl bg-white/[0.03]">
                            <span class="text-lg font-bold text-white block">{{ $profile->current_weight }}</span>
                            <span class="text-xs text-gray-500">کیلوگرم</span>
                        </div>
                        @endif
                        @if($profile->starting_weight)
                        <div class="text-center p-2 rounded-xl bg-white/[0.03]">
                            <span class="text-lg font-bold text-white block">{{ $profile->starting_weight }}</span>
                            <span class="text-xs text-gray-500">وزن شروع</span>
                        </div>
                        @endif
                        @if($profile->profile_completed_at)
                        <div class="text-center p-2 rounded-xl bg-emerald-500/10">
                            <svg class="w-5 h-5 text-emerald-400 mx-auto mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-xs text-emerald-400 font-medium">تکمیل شده</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </aside>

        {{-- ============================================ --}}
        {{-- RIGHT (RTL: Left) — Edit Form              --}}
        {{-- ============================================ --}}
        <div class="flex-1 min-w-0 w-full" x-data="profileForm()" x-init="initForm()">

            <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data" id="profileForm" @submit="submitting = true">
                @csrf
                @method('PUT')

                {{-- Hidden avatar path for controller reference --}}
                <input type="hidden" name="profile_photo_path" value="{{ $profile->profile_photo_path ?? '' }}">

                {{-- ======================================== --}}
                {{-- SECTION 1: Identity                      --}}
                {{-- ======================================== --}}
                <div class="profile-section-card bg-[#181b22] rounded-2xl border border-white/5 mb-5">
                    <div class="px-6 py-4 border-b border-white/5 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-red-500/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-white"> هویت کاربری</h2>
                            <p class="text-xs text-gray-500">اطلاعات اصلی حساب کاربری شما</p>
                        </div>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Name --}}
                            <div>
                                <label for="name" class="profile-label">نام <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                    class="profile-input @error('name') profile-input-error @enderror"
                                    aria-describedby="@error('name') name-error @enderror"
                                    @error('name') aria-invalid="true" @enderror>
                                @error('name')<p class="profile-error" id="name-error">{{ $message }}</p>@enderror
                            </div>
                            {{-- Lastname --}}
                            <div>
                                <label for="lastname" class="profile-label">نام خانوادگی</label>
                                <input type="text" id="lastname" name="lastname" value="{{ old('lastname', $user->lastname ?? '') }}"
                                    class="profile-input @error('lastname') profile-input-error @enderror"
                                    @error('lastname') aria-invalid="true" @enderror>
                                @error('lastname')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5">
                            {{-- Email --}}
                            <div>
                                <label for="email" class="profile-label">ایمیل <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required dir="ltr" class="profile-input text-left @error('email') profile-input-error @enderror"
                                    aria-describedby="@error('email') email-error @enderror"
                                    @error('email') aria-invalid="true" @enderror>
                                @error('email')<p class="profile-error" id="email-error">{{ $message }}</p>@enderror
                            </div>
                            {{-- Athlete Name --}}
                            <div>
                                <label for="athlete_name" class="profile-label">نام ورزشی</label>
                                <input type="text" id="athlete_name" name="athlete_name" value="{{ old('athlete_name', $user->athlete_name ?? '') }}" placeholder="اختیاری"
                                    class="profile-input @error('athlete_name') profile-input-error @enderror"
                                    @error('athlete_name') aria-invalid="true" @enderror>
                                @error('athlete_name')<p class="profile-error">{{ $message }}</p>@enderror
                                <p class="profile-helper">نامی که در رتبه‌بندی و مسابقات نمایش داده می‌شود.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ======================================== --}}
                {{-- SECTION 2: Personal Information           --}}
                {{-- ======================================== --}}
                <div class="profile-section-card bg-[#181b22] rounded-2xl border border-white/5 mb-5">
                    <div class="px-6 py-4 border-b border-white/5 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-500/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-white">اطلاعات شخصی</h2>
                            <p class="text-xs text-gray-500">مشخصات فردی و تماس</p>
                        </div>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Phone --}}
                            <div>
                                <label for="phone" class="profile-label">شماره تلفن</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone', $profile->phone ?? '') }}" dir="ltr" placeholder="09123456789"
                                    class="profile-input text-left @error('phone') profile-input-error @enderror"
                                    @error('phone') aria-invalid="true" @enderror>
                                @error('phone')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                            {{-- Gender --}}
                            <div>
                                <label for="gender" class="profile-label">جنسیت</label>
                                <select id="gender" name="gender" class="profile-input profile-select @error('gender') profile-input-error @enderror"
                                    @error('gender') aria-invalid="true" @enderror>
                                    <option value="">انتخاب کنید...</option>
                                    <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>مرد</option>
                                    <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>زن</option>
                                </select>
                                @error('gender')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-5">
                            {{-- Birth Date --}}
                            <div class="max-w-xs">
                                <label for="birth_date" class="profile-label">تاریخ تولد</label>
                                <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $profile->birth_date ? $profile->birth_date->format('Y-m-d') : '') }}"
                                    class="profile-input @error('birth_date') profile-input-error @enderror"
                                    @error('birth_date') aria-invalid="true" @enderror>
                                @error('birth_date')<p class="profile-error">{{ $message }}</p>@enderror
                                <p class="profile-helper">تاریخ به میلادی ثبت می‌شود.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ======================================== --}}
                {{-- SECTION 3: Physical Profile               --}}
                {{-- ======================================== --}}
                <div class="profile-section-card bg-[#181b22] rounded-2xl border border-white/5 mb-5">
                    <div class="px-6 py-4 border-b border-white/5 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-white">مشخصات بدنی</h2>
                            <p class="text-xs text-gray-500">اندازه‌گیری‌های فیزیکی فعلی و اولیه</p>
                        </div>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            {{-- Height --}}
                            <div>
                                <label for="height" class="profile-label">قد (سانتی‌متر)</label>
                                <input type="number" id="height" name="height" min="0" max="300" step="0.1" value="{{ old('height', $profile->height ?? '') }}" placeholder="175"
                                    class="profile-input @error('height') profile-input-error @enderror"
                                    @error('height') aria-invalid="true" @enderror>
                                @error('height')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                            {{-- Current Weight --}}
                            <div>
                                <label for="current_weight" class="profile-label">وزن فعلی (کیلوگرم)</label>
                                <input type="number" id="current_weight" name="current_weight" min="0" max="500" step="0.1" value="{{ old('current_weight', $profile->current_weight ?? '') }}" placeholder="75"
                                    class="profile-input @error('current_weight') profile-input-error @enderror"
                                    @error('current_weight') aria-invalid="true" @enderror>
                                @error('current_weight')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                            {{-- Starting Weight --}}
                            <div>
                                <label for="starting_weight" class="profile-label">وزن شروع (کیلوگرم)</label>
                                <input type="number" id="starting_weight" name="starting_weight" min="0" max="500" step="0.1" value="{{ old('starting_weight', $profile->starting_weight ?? '') }}" placeholder="اختیاری"
                                    class="profile-input @error('starting_weight') profile-input-error @enderror"
                                    @error('starting_weight') aria-invalid="true" @enderror>
                                @error('starting_weight')<p class="profile-error">{{ $message }}</p>@enderror
                                <p class="profile-helper">وزن اولیه برای پیگیری پیشرفت.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ======================================== --}}
                {{-- SECTION 4: Fitness Profile                --}}
                {{-- ======================================== --}}
                <div class="profile-section-card bg-[#181b22] rounded-2xl border border-white/5 mb-5">
                    <div class="px-6 py-4 border-b border-white/5 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-500/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-white">پروفایل ورزشی</h2>
                            <p class="text-xs text-gray-500">هدف و سطح تجربه تمرینی شما</p>
                        </div>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Fitness Goal --}}
                            <div>
                                <label for="fitness_goal" class="profile-label">هدف تناسب اندام</label>
                                <input type="text" id="fitness_goal" name="fitness_goal" value="{{ old('fitness_goal', $profile->fitness_goal ?? '') }}" placeholder="مثلاً: کاهش وزن، عضله‌سازی"
                                    class="profile-input @error('fitness_goal') profile-input-error @enderror"
                                    @error('fitness_goal') aria-invalid="true" @enderror>
                                @error('fitness_goal')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                            {{-- Experience Level --}}
                            <div>
                                <label for="experience_level" class="profile-label">سطح تجربه</label>
                                <select id="experience_level" name="experience_level" class="profile-input profile-select @error('experience_level') profile-input-error @enderror"
                                    @error('experience_level') aria-invalid="true" @enderror>
                                    <option value="">انتخاب کنید...</option>
                                    <option value="beginner" {{ old('experience_level', $profile->experience_level ?? '') == 'beginner' ? 'selected' : '' }}>مبتدی</option>
                                    <option value="intermediate" {{ old('experience_level', $profile->experience_level ?? '') == 'intermediate' ? 'selected' : '' }}>متوسط</option>
                                    <option value="advanced" {{ old('experience_level', $profile->experience_level ?? '') == 'advanced' ? 'selected' : '' }}>پیشرفته</option>
                                </select>
                                @error('experience_level')<p class="profile-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ======================================== --}}
                {{-- SECTION 5: Biography                      --}}
                {{-- ======================================== --}}
                <div class="profile-section-card bg-[#181b22] rounded-2xl border border-white/5 mb-5">
                    <div class="px-6 py-4 border-b border-white/5 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-purple-500/10 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-white">درباره ورزشکار</h2>
                            <p class="text-xs text-gray-500">معرفی کوتاه خودتان</p>
                        </div>
                    </div>
                    <div class="px-6 py-5">
                        <label for="bio" class="profile-label">بیوگرافی</label>
                        <textarea id="bio" name="bio" rows="4" maxlength="500" placeholder="درباره خودتان، تجربیات ورزشی و اهدافتان بگویید..."
                            class="profile-input resize-none @error('bio') profile-input-error @enderror"
                            @error('bio') aria-invalid="true" @enderror
                            @input="bioCount = $el.value.length">{{ old('bio', $profile->bio ?? '') }}</textarea>
                        <div class="flex items-center justify-between mt-1.5">
                            @error('bio')<p class="profile-error">{{ $message }}</p>
                            @else
                            <span></span>
                            @enderror
                            <span class="text-xs text-gray-400" x-text="bioCount + '/500'">0/500</span>
                        </div>
                    </div>
                </div>

                {{-- ======================================== --}}
                {{-- ACTION BAR                               --}}
                {{-- ======================================== --}}
                <div class="profile-section-card bg-[#181b22] rounded-2xl border border-white/5 mb-5 sticky bottom-4 z-10">
                    <div class="px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <a href="{{ route('member.profile.photos') }}" class="text-sm text-gray-400 hover:text-red-400 font-medium transition-colors inline-flex items-center gap-1.5 order-2 sm:order-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            مشاهده عکس‌های پیشرفت
                        </a>
                        <div class="flex items-center gap-3 order-1 sm:order-2">
                            <a href="{{ route('member.dashboard') }}" class="px-4 py-2.5 text-sm font-medium text-gray-400 bg-white/5 hover:bg-white/10 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-gray-400">بازگشت</a>
                            <button type="submit" :disabled="submitting" class="profile-btn-primary inline-flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                <svg x-show="submitting" x-cloak class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                <span x-text="submitting ? 'در حال ذخیره...' : 'ذخیره تغییرات'">ذخیره تغییرات</span>
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ================================================
   Profile Page Scoped Styles
   ================================================ */

/* Page Background */
.profile-page-bg {
    background-color: var(--gp-canvas);
    background-image:
        radial-gradient(ellipse 80% 60% at 15% 0%, rgba(220, 38, 38, 0.06) 0%, transparent 60%),
        radial-gradient(ellipse 60% 50% at 85% 100%, rgba(59, 130, 246, 0.04) 0%, transparent 60%);
}

/* Sidebar Card */
.profile-sidebar-card {
    transition: border-color 0.3s ease;
}
.profile-sidebar-card:hover {
    border-color: rgba(255,255,255,0.1);
}

/* Section Cards */
.profile-section-card {
    transition: border-color 0.3s ease;
}
.profile-section-card:hover {
    border-color: rgba(255,255,255,0.1);
}

/* Labels */
.profile-label {
    display: block;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #9ca3af;
    margin-bottom: 0.375rem;
}

/* Inputs */
.profile-input {
    display: block;
    width: 100%;
    padding: 0.625rem 0.875rem;
    font-size: 0.875rem;
    line-height: 1.5;
    color: #f0f2f5;
    background-color: #111318;
    border: 1.5px solid rgba(255,255,255,0.1);
    border-radius: 0.75rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}
.profile-input:focus {
    outline: none;
    border-color: rgba(220, 38, 38, 0.5);
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
}
.profile-input::placeholder {
    color: #555a6e;
}
.profile-input-error {
    border-color: #ef4444;
}
.profile-input-error:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
}

/* Select */
.profile-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: left 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-left: 2.5rem;
}

/* Error Text */
.profile-error {
    font-size: 0.75rem;
    color: #ef4444;
    margin-top: 0.25rem;
}

/* Helper Text */
.profile-helper {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 0.25rem;
}

/* Primary Button */
.profile-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.625rem 1.5rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: #fff;
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    border: none;
    border-radius: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
}
.profile-btn-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #b91c1c, #991b1b);
    box-shadow: 0 4px 16px rgba(220, 38, 38, 0.4);
    transform: translateY(-1px);
}
.profile-btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* Line Clamp for bio preview */
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Date input RTL fix */
input[type="date"] {
    direction: ltr;
    text-align: right;
}
input[type="date"]::-webkit-calendar-picker-indicator {
    direction: rtl;
}

/* Number input spinners RTL */
input[type="number"] {
    direction: ltr;
    text-align: right;
}
</style>
@endpush

@push('scripts')
<script>
function profileSidebar() {
    return {
        avatarSrc: '{{ $user->profile_photo_url ?? asset("images/default-avatar.svg") }}',
        hasPendingSelection: false,
        uploading: false,
        uploadProgress: 0,
        pendingFile: null,

        init() {
            this.avatarSrc = '{{ $user->profile_photo_url ?? asset("images/default-avatar.svg") }}';
        },

        previewAvatar(event) {
            const file = event.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                notify('error', 'خطا', 'حجم فایل نباید بیشتر از ۲ مگابایت باشد.');
                event.target.value = '';
                return;
            }
            if (!['image/jpeg', 'image/png', 'image/gif'].includes(file.type)) {
                notify('error', 'خطا', 'فقط فایل‌های JPG، PNG و GIF مجاز هستند.');
                event.target.value = '';
                return;
            }
            this.pendingFile = file;
            this.hasPendingSelection = true;
            this.avatarSrc = URL.createObjectURL(file);
        },

        cancelAvatarSelection() {
            this.hasPendingSelection = false;
            this.pendingFile = null;
            this.avatarSrc = '{{ $user->profile_photo_url ?? asset("images/default-avatar.svg") }}';
            this.$refs.avatarFileInput.value = '';
        },

        submitAvatar() {
            if (!this.pendingFile) return;
            this.uploading = true;
            this.uploadProgress = 0;

            const formData = new FormData();
            formData.append('profile_photo', this.pendingFile);
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'POST');

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route("member.profile.updatePhoto") }}', true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    this.uploadProgress = Math.round((e.loaded / e.total) * 100);
                }
            });

            xhr.onload = () => {
                this.uploading = false;
                this.hasPendingSelection = false;
                this.pendingFile = null;
                this.$refs.avatarFileInput.value = '';

                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.url) {
                            this.avatarSrc = response.url + '?t=' + Date.now();
                        }
                        notify('success', 'عکس پروفایل با موفقیت به‌روزرسانی شد.');
                    } catch {
                        notify('success', 'عکس پروفایل با موفقیت به‌روزرسانی شد.');
                    }
                } else {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        const msg = response.message || (response.errors && response.errors.profile_photo ? response.errors.profile_photo[0] : 'خطا در آپلود عکس.');
                        notify('error', 'خطا', msg);
                    } catch {
                        notify('error', 'خطا', 'خطا در آپلود عکس پروفایل.');
                    }
                    this.avatarSrc = '{{ $user->profile_photo_url ?? asset("images/default-avatar.svg") }}';
                }
            };

            xhr.onerror = () => {
                this.uploading = false;
                this.hasPendingSelection = false;
                this.pendingFile = null;
                this.$refs.avatarFileInput.value = '';
                this.avatarSrc = '{{ $user->profile_photo_url ?? asset("images/default-avatar.svg") }}';
                notify('error', 'خطا', 'خطا در اتصال به سرور.');
            };

            xhr.send(formData);
        }
    };
}

function profileForm() {
    return {
        submitting: false,
        bioCount: {{ mb_strlen(old('bio', $profile->bio ?? '')) }},

        initForm() {
            this.bioCount = {{ mb_strlen(old('bio', $profile->bio ?? '')) }};
        }
    };
}
</script>
@endpush
