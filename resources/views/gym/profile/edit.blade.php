@extends('layouts.member')

@section('title', 'ویرایش پروفایل')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">ویرایش پروفایل</h1>
        <p class="text-gray-600 mt-1">اطلاعات شخصی خود را به‌روزرسانی کنید.</p>
    </div>

    <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        @csrf
        @method('PUT')

        {{-- Profile Photo Upload --}}
        <div class="px-6 py-5 border-b border-gray-200" x-data="photoUpload()">
            <label class="block text-sm font-medium text-gray-700 mb-3">عکس پروفایل</label>
            <div class="flex items-center gap-5">
                <div class="relative">
                    <template x-if="preview">
                        <img :src="preview" alt="Avatar" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                    </template>
                    <template x-if="!preview">
                        @if($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}" alt="Avatar" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">
                        @else
                            <span class="w-20 h-20 rounded-full bg-gradient-to-br from-red-400 to-red-500 flex items-center justify-center text-white text-2xl font-bold">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                        @endif
                    </template>
                </div>
                <div class="flex-1">
                    <label for="profile_photo" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        انتخاب عکس
                    </label>
                    <input type="file" id="profile_photo" accept="image/*" class="hidden"
                           @change="if($event.target.files[0]) { preview = URL.createObjectURL($event.target.files[0]); uploadPhoto($event.target.files[0]); }">
                    <p class="text-xs text-gray-400 mt-1">JPG، PNG یا GIF. حداکثر ۲ مگابایت.</p>
                    <div x-show="uploading" class="mt-2">
                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                            <div class="bg-indigo-600 h-1.5 rounded-full transition-all" :style="'width:' + progress + '%'"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1" x-text="progress + '%'"></p>
                    </div>
                    <div x-show="uploaded" x-cloak class="mt-2 text-xs text-emerald-600 font-medium">عکس با موفقیت آپلود شد!</div>
                    @error('profile_photo')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Fields --}}
        <div class="px-6 py-5 space-y-5">
            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">نام کامل</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-4 py-2.5 border @error('name') border-red-500 @enderror">
                @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">آدرس ایمیل</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-4 py-2.5 border @error('email') border-red-500 @enderror">
                @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Phone --}}
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">شماره تلفن</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->profile->phone ?? '') }}"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-4 py-2.5 border @error('phone') border-red-500 @enderror">
                @error('phone')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Bio --}}
            <div>
                <label for="bio" class="block text-sm font-medium text-gray-700">بیوگرافی</label>
                <textarea id="bio" name="bio" rows="4" placeholder="درباره خودتان بگویید..."
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm px-4 py-2.5 border @error('bio') border-red-500 @enderror">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
                @error('bio')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
            <a href="{{ route('member.profile.photos') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">مشاهده عکس‌های پیشرفت</a>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">ذخیره تغییرات</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function photoUpload() {
    return {
        preview: null,
        uploading: false,
        uploaded: false,
        progress: 0,
        uploadPhoto(file) {
            this.uploading = true;
            this.uploaded = false;
            this.progress = 0;
            const formData = new FormData();
            formData.append('profile_photo', file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            formData.append('_method', 'POST');

            const xhr = new XMLHttpRequest();
            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    this.progress = Math.round((e.loaded / e.total) * 100);
                }
            });
            xhr.addEventListener('load', () => {
                this.uploading = false;
                if (xhr.status === 200 || xhr.status === 302) {
                    this.uploaded = true;
                    setTimeout(() => { this.uploaded = false; }, 3000);
                } else {
                    this.preview = null;
                    alert('آپلود عکس ناموفق بود. لطفاً دوباره تلاش کنید.');
                }
            });
            xhr.addEventListener('error', () => {
                this.uploading = false;
                this.preview = null;
                alert('خطا در آپلود عکس.');
            });
            xhr.open('POST', '{{ route("member.profile.updatePhoto") }}');
            xhr.send(formData);
        }
    }
}
</script>
@endpush
