@props([
    'variant' => 'gold',
])

@php
    $variantClasses = match($variant) {
        'brand' => 'bg-[#F1C207] text-slate-950 font-black shadow-2xs',
        'cyan' => 'bg-slate-900 text-white',
        'dark' => 'bg-slate-900 text-white',
        'gold' => 'bg-[#F1C207]/15 text-[#856500] border border-[#F1C207]/40 font-bold',
        'emerald' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'rose' => 'bg-rose-50 text-rose-700 border border-rose-200',
        'amber' => 'bg-amber-50 text-amber-700 border border-amber-200',
        'blue' => 'bg-blue-50 text-blue-700 border border-blue-200',
        'slate' => 'bg-slate-100 text-slate-700 border border-slate-200',
        default => 'bg-slate-100 text-slate-700 border border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] uppercase font-bold tracking-wider {$variantClasses}"]) }}>
    {{ $slot }}
</span>
