@extends('layouts.member')

@section('title', 'عکس‌های پیشرفت')

@section('content')
<div class="space-y-6" x-data="{ uploadForm: false, compareMode: false, selectedPhotos: [] }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">عکس‌های پیشرفت</h1>
            <p class="text-gray-600 mt-1">تغییرات ظاهری خود را در طول زمان پیگیری کنید.</p>
        </div>
        <div class="flex items-center gap-3">
            @if($photos && $photos->count() >= 2)
            <button @click="compareMode = !compareMode; selectedPhotos = []" :class="compareMode ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300'" class="px-4 py-2 text-sm font-medium rounded-lg transition">
                {{ compareMode ? 'لغو مقایسه' : 'مقایسه' }}
            </button>
            @endif
            <button @click="uploadForm = !uploadForm" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                + آپلود عکس
            </button>
        </div>
    </div>

    {{-- Before/After Comparison --}}
    <template x-if="compareMode && selectedPhotos.length === 2">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">قبل و بعد</h2>
            <div class="grid grid-cols-2 gap-6">
                <div class="text-center">
                    <p class="text-sm font-medium text-gray-500 mb-2">قبل</p>
                    <img :src="selectedPhotos[0].url" alt="Before" class="w-full rounded-xl object-cover aspect-[3/4]">
                    <p class="text-sm text-gray-600 mt-2" x-text="selectedPhotos[0].date"></p>
                    <p class="text-xs text-gray-400" x-text="selectedPhotos[0].weight ? selectedPhotos[0].weight + ' kg' : ''"></p>
                </div>
                <div class="text-center">
                    <p class="text-sm font-medium text-gray-500 mb-2">بعد</p>
                    <img :src="selectedPhotos[1].url" alt="After" class="w-full rounded-xl object-cover aspect-[3/4]">
                    <p class="text-sm text-gray-600 mt-2" x-text="selectedPhotos[1].date"></p>
                    <p class="text-xs text-gray-400" x-text="selectedPhotos[1].weight ? selectedPhotos[1].weight + ' kg' : ''"></p>
                </div>
            </div>
        </div>
    </template>

    {{-- Upload Form --}}
    <template x-if="uploadForm">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">آپلود عکس پیشرفت</h2>
            <form method="POST" action="{{ route('member.profile.photos') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">عکس</label>
                        <input type="file" name="image" accept="image/*" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                        @error('image')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وزن (کیلوگرم)</label>
                        <input type="number" name="weight" step="0.1" value="{{ old('weight') }}" placeholder="مثلاً ۷۵.۵"
                            class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('weight') border-red-500 @enderror">
                        @error('weight')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">چربی بدن (%)</label>
                        <input type="number" name="body_fat" step="0.1" value="{{ old('body_fat') }}" placeholder="مثلاً ۱۸.۵"
                            class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('body_fat') border-red-500 @enderror">
                        @error('body_fat')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">یادداشت‌ها</label>
                        <textarea name="notes" rows="2" placeholder="حال شما چطور است؟ مشاهدات خود را بنویسید..."
                            class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                        @error('notes')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="uploadForm = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">لغو</button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">آپلود</button>
                </div>
            </form>
        </div>
    </template>

    {{-- Photo Timeline --}}
    @if($photos && $photos->count())
    <div class="space-y-4">
        @foreach($photos as $photo)
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" x-data="{ selected: false }">
            <div class="sm:flex">
                <div class="sm:w-72 flex-shrink-0 relative">
                    <img src="{{ $photo->image_url }}" alt="Progress photo" class="w-full h-64 sm:h-full object-cover">
                    @if($photo->review_status)
                    <span class="absolute top-3 left-3 px-2.5 py-1 text-xs font-medium rounded-full
                        {{ $photo->review_status === 'approved' ? 'bg-green-100 text-green-700' : ($photo->review_status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ ucfirst($photo->review_status) }}
                    </span>
                    @endif
                </div>
                <div class="p-5 flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $photo->created_at->format('F j, Y') }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $photo->created_at->diffForHumans() }}</p>
                        </div>
                        @if(compareMode)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" @change="
                                if($event.target.checked) {
                                    if(selectedPhotos.length < 2) {
                                        selectedPhotos.push({url: '{{ $photo->image_url }}', date: '{{ $photo->created_at->format('M j, Y') }}', weight: '{{ $photo->weight ?? '' }}'});
                                    } else {
                                        $event.target.checked = false;
                                    }
                                } else {
                                    selectedPhotos = selectedPhotos.filter(p => p.url !== '{{ $photo->image_url }}');
                                }
                            " class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-600">انتخاب</span>
                        </label>
                        @endif
                    </div>
                    <div class="flex gap-6 mt-3">
                        @if($photo->weight)
                        <div>
                            <p class="text-xs text-gray-400">وزن</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $photo->weight }} kg</p>
                        </div>
                        @endif
                        @if($photo->body_fat)
                        <div>
                            <p class="text-xs text-gray-400">چربی بدن</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $photo->body_fat }}%</p>
                        </div>
                        @endif
                    </div>
                    @if($photo->notes)
                    <p class="text-sm text-gray-600 mt-3">{{ $photo->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <h3 class="text-lg font-semibold text-gray-900 mt-4">هنوز عکس پیشرفتی آپلود نشده</h3>
        <p class="text-gray-500 mt-1">اولین عکس خود را آپلود کنید تا پیشرفت بصری خود را پیگیری کنید.</p>
        <button @click="uploadForm = true" class="mt-4 px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">آپلود اولین عکس</button>
    </div>
    @endif
</div>
@endsection
