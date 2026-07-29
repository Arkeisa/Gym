@extends('gym.layouts.admin')

@section('title', 'ویرایش کاربر')

@section('header', 'ویرایش کاربر')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" class="p-2 rounded-lg hover:bg-gray-100 transition">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">ویرایش کاربر</h1>
            <p class="text-sm text-gray-500">{{ $user->name }} {{ $user->lastname }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Info --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">اطلاعات پایه</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">نام <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">نام خانوادگی</label>
                                <input type="text" name="lastname" value="{{ old('lastname', $user->lastname) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                                @error('lastname')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">ایمیل <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">شماره تلفن</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">وضعیت حساب</h2>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="status" value="active" {{ old('status', $user->status) === 'active' ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300">
                                <span class="text-sm font-medium text-gray-700">فعال</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="status" value="blocked" {{ old('status', $user->status) === 'blocked' ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300">
                                <span class="text-sm font-medium text-gray-700">مسدود</span>
                            </label>
                        </div>
                        @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Roles --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h2 class="text-lg font-semibold text-gray-900">نقش‌ها</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        @foreach($roles ?? [] as $role)
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                                <span class="text-sm font-medium text-gray-700">{{ $role->name }}</span>
                            </label>
                        @endforeach
                        @error('roles')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Submit --}}
                <div class="rounded-xl bg-white shadow ring-1 ring-gray-950/5 p-6">
                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                            ذخیره تغییرات
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="w-full rounded-lg bg-gray-100 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition text-center">
                            انصراف
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
