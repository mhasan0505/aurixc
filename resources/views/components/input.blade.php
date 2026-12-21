@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
])

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $name }}" class="block font-semibold text-xs text-slate-700">
            {{ $label }} @if($required)<span class="text-rose-600">*</span>@endif
        </label>
    @endif

    <input type="{{ $type }}"
           id="{{ $name }}"
           name="{{ $name }}"
           value="{{ old($name, $value) }}"
           placeholder="{{ $placeholder }}"
           {{ $required ? 'required' : '' }}
           {{ $attributes->merge(['class' => 'w-full text-xs p-2.5 border border-slate-200 bg-slate-50 focus:bg-white rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-slate-900 focus:outline-none transition shadow-sm text-slate-900']) }}>

    @error($name)
        <span class="text-rose-600 text-[10px] block mt-0.5">{{ $message }}</span>
    @enderror
</div>
