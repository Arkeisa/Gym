@extends('layouts.app')

@section('title', 'ویرایش تخفیف - Supermarket Taatilat')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 mt-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-2xl font-extrabold text-gray-900 text-center mb-8">ویرایش تخفیف</h2>
        <form action="{{ url('dash/update-discount', $discount->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">کد تخفیف <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $discount->code) }}" required class="form-control w-full" style="text-transform: uppercase;">
                    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">درصد تخفیف <span class="text-red-500">*</span></label>
                    <input type="number" name="percentage" value="{{ old('percentage', $discount->percentage) }}" required class="form-control w-full" min="0.01" max="100" step="0.01">
                    @error('percentage') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">تاریخ شروع <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', $discount->start_date->format('Y-m-d')) }}" required class="form-control w-full">
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">تاریخ پایان <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date', $discount->end_date->format('Y-m-d')) }}" required class="form-control w-full">
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">حداقل مبلغ سفارش (تومان)</label>
                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $discount->min_order_amount) }}" class="form-control w-full" min="0">
                    @error('min_order_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">حداکثر دفعات استفاده</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses', $discount->max_uses) }}" class="form-control w-full" min="1">
                    @error('max_uses') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-5">
                <label class="block text-gray-700 text-sm font-bold mb-2">توضیحات</label>
                <textarea name="description" rows="3" class="form-control w-full resize-none">{{ old('description', $discount->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4 mt-6">
                <button type="submit" class="btn btn-primary flex-1">بروزرسانی تخفیف</button>
                <a href="/dash" class="btn btn-outline-secondary flex-1 text-center">کنسل</a>
            </div>
        </form>
    </div>
</div>
@endsection
