@extends('layouts.member')

@section('title', 'عضویت اولیه')

@section('content')
<div class="max-w-2xl mx-auto" x-data="onboardingForm()">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ $form->title ?? 'خوش آمدید! بیایید شروع کنیم' }}</h1>
        @if($form->description)
        <p class="text-gray-600 mt-1">{{ $form->description }}</p>
        @endif
    </div>

    {{-- Progress --}}
    <div class="mb-6">
        <div class="flex justify-between text-sm text-gray-500 mb-2">
            <span>مرحله <span x-text="currentStep + 1"></span> از <span x-text="totalSteps"></span></span>
            <span x-text="Math.round(((currentStep + 1) / totalSteps) * 100) + '%'"></span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-indigo-600 rounded-full h-2 transition-all duration-300" :style="{ width: ((currentStep + 1) / totalSteps * 100) + '%' }"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('onboarding.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        @csrf

        {{-- Form Fields --}}
        <div class="px-6 py-6 space-y-5">
            @foreach($form->fields as $index => $field)
            <div x-show="currentStep === {{ $field->step ?? 0 }}" x-transition>
                <label for="field_{{ $field->id }}" class="block text-sm font-medium text-gray-700 mb-1">
                    {{ $field->label }}
                    @if($field->required) <span class="text-red-500">*</span> @endif
                </label>
                @if($field->help_text)
                <p class="text-xs text-gray-400 mb-2">{{ $field->help_text }}</p>
                @endif

                {{-- Text Input --}}
                @if($field->type === 'text')
                <input type="text" id="field_{{ $field->id }}" name="fields[{{ $field->id }}]"
                    x-model="formData['{{ $field->id }}']"
                    value="{{ old('fields.' . $field->id, $field->default_value ?? '') }}"
                    placeholder="{{ $field->placeholder ?? '' }}"
                    {{ $field->required ? 'required' : '' }}
                    class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('fields.' . $field->id) border-red-500 @enderror">

                {{-- Textarea --}}
                @elseif($field->type === 'textarea')
                <textarea id="field_{{ $field->id }}" name="fields[{{ $field->id }}]"
                    x-model="formData['{{ $field->id }}']"
                    rows="4"
                    placeholder="{{ $field->placeholder ?? '' }}"
                    {{ $field->required ? 'required' : '' }}
                    class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('fields.' . $field->id) border-red-500 @enderror">{{ old('fields.' . $field->id, $field->default_value ?? '') }}</textarea>

                {{-- Select --}}
                @elseif($field->type === 'select')
                <select id="field_{{ $field->id }}" name="fields[{{ $field->id }}]"
                    x-model="formData['{{ $field->id }}']"
                    {{ $field->required ? 'required' : '' }}
                    class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('fields.' . $field->id) border-red-500 @enderror">
                    <option value="">{{ $field->placeholder ?? 'انتخاب کنید...' }}</option>
                    @foreach($field->options as $value => $label)
                    <option value="{{ $value }}" {{ old('fields.' . $field->id, $field->default_value ?? '') == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>

                {{-- Radio --}}
                @elseif($field->type === 'radio')
                <div class="space-y-2">
                    @foreach($field->options as $value => $label)
                    <label class="flex items-center gap-3 p-3 rounded-lg border transition cursor-pointer"
                        :class="formData['{{ $field->id }}'] === '{{ $value }}' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'">
                        <input type="radio" name="fields[{{ $field->id }}]" value="{{ $value }}"
                            x-model="formData['{{ $field->id }}']"
                            {{ old('fields.' . $field->id, $field->default_value ?? '') == $value ? 'checked' : '' }}
                            {{ $field->required ? 'required' : '' }}
                            class="text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>

                {{-- Checkbox --}}
                @elseif($field->type === 'checkbox')
                <div class="space-y-2">
                    @foreach($field->options as $value => $label)
                    <label class="flex items-center gap-3 p-3 rounded-lg border transition cursor-pointer"
                        :class="formData['{{ $field->id }}'] && formData['{{ $field->id }}'].includes('{{ $value }}') ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'">
                        <input type="checkbox" name="fields[{{ $field->id }}][]" value="{{ $value }}"
                            @change="toggleCheckbox('{{ $field->id }}', '{{ $value }}')"
                            {{ in_array($value, old('fields.' . $field->id, $field->default_value ?? [])) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>

                {{-- Date --}}
                @elseif($field->type === 'date')
                <input type="date" id="field_{{ $field->id }}" name="fields[{{ $field->id }}]"
                    x-model="formData['{{ $field->id }}']"
                    value="{{ old('fields.' . $field->id, $field->default_value ?? '') }}"
                    {{ $field->required ? 'required' : '' }}
                    class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('fields.' . $field->id) border-red-500 @enderror">

                {{-- Number --}}
                @elseif($field->type === 'number')
                <input type="number" id="field_{{ $field->id }}" name="fields[{{ $field->id }}]"
                    x-model="formData['{{ $field->id }}']"
                    value="{{ old('fields.' . $field->id, $field->default_value ?? '') }}"
                    placeholder="{{ $field->placeholder ?? '' }}"
                    step="{{ $field->step ?? '1' }}"
                    min="{{ $field->min ?? '' }}"
                    max="{{ $field->max ?? '' }}"
                    {{ $field->required ? 'required' : '' }}
                    class="block w-full rounded-lg border-gray-300 text-sm px-4 py-2.5 border focus:border-indigo-500 focus:ring-indigo-500 @error('fields.' . $field->id) border-red-500 @enderror">

                {{-- File --}}
                @elseif($field->type === 'file')
                <input type="file" id="field_{{ $field->id }}" name="fields[{{ $field->id }}]"
                    accept="{{ $field->accept ?? '*/*' }}"
                    {{ $field->required ? 'required' : '' }}
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                @endif

                @error('fields.' . $field->id)<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            @endforeach
        </div>

        {{-- Navigation --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
            <button type="button" x-show="currentStep > 0" @click="currentStep--"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                قبلی
            </button>
            <div x-show="currentStep === 0"></div>

            <div class="flex gap-3">
                <button type="button" x-show="currentStep < totalSteps - 1" @click="currentStep++"
                    class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    بعدی
                </button>
                <button type="submit" x-show="currentStep === totalSteps - 1"
                    class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    ثبت
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function onboardingForm() {
    return {
        currentStep: 0,
        formData: @json(old('fields', [])),
        steps: @json(collect($form->fields)->pluck('step')->unique()->values()),
        get totalSteps() {
            return this.steps.length || 1;
        },
        toggleCheckbox(fieldId, value) {
            if (!this.formData[fieldId]) {
                this.formData[fieldId] = [];
            }
            const index = this.formData[fieldId].indexOf(value);
            if (index > -1) {
                this.formData[fieldId].splice(index, 1);
            } else {
                this.formData[fieldId].push(value);
            }
        }
    };
}
</script>
@endsection
