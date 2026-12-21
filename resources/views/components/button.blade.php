@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition duration-200 shadow-sm disabled:opacity-50';
    
    $variantClasses = match($variant) {
        'brand' => 'bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 font-black shadow-md',
        'primary' => 'bg-slate-900 hover:bg-slate-800 text-white shadow-md',
        'dark' => 'bg-slate-900 hover:bg-black text-white shadow-md',
        'secondary' => 'bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200',
        'outline' => 'border border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white',
        default => 'bg-slate-900 text-white hover:bg-slate-800',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </button>
@endif
