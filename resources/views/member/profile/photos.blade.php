@extends('layouts.member')

@section('title', 'عکس‌های پیشرفت')

@section('content')
<div class="space-y-6" x-data="{ uploadForm: false, compareMode: false, selectedPhotos: [] }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">عکس‌های پیشرفت</h1>
            <p class="text-gray-400 mt-1">تغییرات ظاهری خود را در طول زمان پیگیری کنید.</p>
        </div>
        <div class="flex items-center gap-3">
            @if($photos && $photos->count() >= 2)
            <button @click="compareMode = !compareMode; selectedPhotos = []" :class="compareMode ? 'bg-red-600 text-white' : 'bg-white/5 text-gray-300 border border-white/10'" class="px-4 py-2 text-sm font-medium rounded-lg transition">
                {{ compareMode ? 'لغو مقایسه' : 'مقایسه' }}
            </button>
            @endif
            <button @click="uploadForm = !uploadForm" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition shadow-lg shadow-red-600/25">
                + آپلود عکس
            </button>
        </div>
    </div>

    {{-- Pending Photos --}}
    @if($pendingPhotos && $pendingPhotos->count())
    <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4">
        <h2 class="font-semibold text-red-400 mb-2">آپلودهای عقب‌افتاده</h2>
        <p class="text-sm text-red-400/80 mb-3">شما {{ $pendingPhotos->count() }} عکس آپلود نشده دارید. لطفاً پیشرفت خود را ثبت کنید.</p>
        @foreach($pendingPhotos as $pending)
        <div class="bg-[#181b22] rounded-lg border border-white/5 p-3 mb-2 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-white">{{ $pending->label ?? 'عکس پیشرفت' }}</p>
                <p class="text-xs text-gray-500">مهلت: {{ $pending->due_date ? \Morilog\Jalali\Jalalian::fromCarbon($pending->due_date)->format('Y/m/d') : '-' }}</p>
            </div>
            <span class="text-xs text-red-400 font-medium">آپلود نشده</span>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Before/After Comparison --}}
    <template x-if="compareMode && selectedPhotos.length === 2">
        <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
            <h2 class="text-lg font-bold text-white mb-4">قبل و بعد</h2>
            <div class="grid grid-cols-2 gap-6">
                <div class="text-center">
                    <p class="text-sm font-medium text-gray-400 mb-2">قبل</p>
                    <img :src="selectedPhotos[0].url" alt="قبل" class="w-full rounded-xl object-cover aspect-[3/4]">
                    <p class="text-sm text-gray-300 mt-2" x-text="selectedPhotos[0].date"></p>
                    <p class="text-xs text-gray-500" x-text="selectedPhotos[0].weight ? selectedPhotos[0].weight + ' kg' : ''"></p>
                </div>
                <div class="text-center">
                    <p class="text-sm font-medium text-gray-400 mb-2">بعد</p>
                    <img :src="selectedPhotos[1].url" alt="بعد" class="w-full rounded-xl object-cover aspect-[3/4]">
                    <p class="text-sm text-gray-300 mt-2" x-text="selectedPhotos[1].date"></p>
                    <p class="text-xs text-gray-500" x-text="selectedPhotos[1].weight ? selectedPhotos[1].weight + ' kg' : ''"></p>
                </div>
            </div>
        </div>
    </template>

    {{-- Upload Form --}}
    <template x-if="uploadForm">
        <div class="bg-[#181b22] rounded-2xl border border-white/5 p-6">
            <h2 class="text-lg font-bold text-white mb-4">آپلود عکس پیشرفت</h2>
            <form method="POST" action="{{ route('member.profile.photos') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">عکس</label>
                        <input type="file" name="image" accept="image/*" required class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-red-500/10 file:text-red-400 hover:file:bg-red-500/20">
                        @error('image')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">وزن (کیلوگرم)</label>
                        <input type="number" name="weight" step="0.1" value="{{ old('weight') }}" placeholder="مثلاً ۷۵.۵"
                            class="block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('weight') border-red-500/50 @enderror">
                        @error('weight')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">چربی بدن (%)</label>
                        <input type="number" name="body_fat" step="0.1" value="{{ old('body_fat') }}" placeholder="مثلاً ۱۸.۵"
                            class="block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('body_fat') border-red-500/50 @enderror">
                        @error('body_fat')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-1">یادداشت‌ها</label>
                        <textarea name="notes" rows="2" placeholder="حال شما چطور است؟ مشاهدات خود را بنویسید..."
                            class="block w-full rounded-lg bg-[#111318] border border-white/10 text-white text-sm px-4 py-2.5 focus:border-red-500/50 focus:ring-2 focus:ring-red-500/20 @error('notes') border-red-500/50 @enderror">{{ old('notes') }}</textarea>
                        @error('notes')<p class="text-sm text-red-400 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="uploadForm = false" class="px-4 py-2 text-sm font-medium text-gray-400 bg-white/5 rounded-lg hover:bg-white/10 transition">لغو</button>
                    <button type="submit" class="px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition shadow-lg shadow-red-600/25">آپلود</button>
                </div>
            </form>
        </div>
    </template>

    {{-- Photo Timeline --}}
    @if($photos && $photos->count())
    <div class="space-y-4">
        @foreach($photos as $photo)
        <div class="bg-[#181b22] rounded-2xl border border-white/5 overflow-hidden" x-data="{ selected: false }">
            <div class="sm:flex">
                <div class="sm:w-72 flex-shrink-0 relative">
                    <img src="{{ $photo->image_url }}" alt="عکس پیشرفت" class="w-full h-64 sm:h-full object-cover">
                    @if($photo->review_status)
                    <span class="absolute top-3 left-3 px-2.5 py-1 text-xs font-medium rounded-full
                        {{ $photo->review_status === 'approved' ? 'bg-emerald-500/15 text-emerald-400' : ($photo->review_status === 'rejected' ? 'bg-red-500/15 text-red-400' : 'bg-amber-500/15 text-amber-400') }}">
                        {{ $photo->review_status === 'approved' ? 'تأیید شده' : ($photo->review_status === 'rejected' ? 'رد شده' : 'در انتظار بررسی') }}
                    </span>
                    @endif
                </div>
                <div class="p-5 flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-white">{{ \Morilog\Jalali\Jalalian::fromCarbon($photo->created_at)->format('Y/m/d') }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $photo->created_at->diffForHumans() }}</p>
                        </div>
                        @if(compareMode)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" @change="
                                if($event.target.checked) {
                                    if(selectedPhotos.length < 2) {
                                        selectedPhotos.push({url: '{{ $photo->image_url }}', date: '{{ \Morilog\Jalali\Jalalian::fromCarbon($photo->created_at)->format('Y/m/d') }}', weight: '{{ $photo->weight ?? '' }}'});
                                    } else {
                                        $event.target.checked = false;
                                    }
                                } else {
                                    selectedPhotos = selectedPhotos.filter(p => p.url !== '{{ $photo->image_url }}');
                                }
                            " class="rounded border-white/10 bg-[#111318] text-red-500 focus:ring-red-500/20">
                            <span class="text-sm text-gray-400">انتخاب</span>
                        </label>
                        @endif
                    </div>
                    <div class="flex gap-6 mt-3">
                        @if($photo->weight)
                        <div>
                            <p class="text-xs text-gray-500">وزن</p>
                            <p class="text-sm font-semibold text-white">{{ $photo->weight }} kg</p>
                        </div>
                        @endif
                        @if($photo->body_fat)
                        <div>
                            <p class="text-xs text-gray-500">چربی بدن</p>
                            <p class="text-sm font-semibold text-white">{{ $photo->body_fat }}%</p>
                        </div>
                        @endif
                    </div>
                    @if($photo->notes)
                    <p class="text-sm text-gray-400 mt-3">{{ $photo->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-[#181b22] rounded-2xl border border-white/5 p-12 text-center">
        <svg class="w-16 h-16 text-gray-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <h3 class="text-lg font-semibold text-white mt-4">هنوز عکس پیشرفتی آپلود نشده</h3>
        <p class="text-gray-500 mt-1">اولین عکس خود را آپلود کنید تا پیشرفت بصری خود را پیگیری کنید.</p>
        <button @click="uploadForm = true" class="mt-4 px-5 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition shadow-lg shadow-red-600/25">آپلود اولین عکس</button>
    </div>
    @endif
</div>
@endsection
