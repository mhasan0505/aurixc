@props([
    'amount',
    'original' => null,
    'currency' => '৳',
    'size' => 'base', // 'sm', 'base', 'lg', 'xl', '2xl', '3xl'
])

@php
    $sizeClasses = match($size) {
        'sm' => 'text-xs',
        'lg' => 'text-lg',
        'xl' => 'text-xl',
        '2xl' => 'text-2xl sm:text-3xl',
        '3xl' => 'text-3xl sm:text-4xl',
        default => 'text-sm font-semibold',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex items-baseline space-x-2']) }}>
    <span class="font-bold text-slate-900 {{ $sizeClasses }}">
        {{ $currency }}{{ number_format($amount) }}
    </span>

    @if($original && $original > $amount)
        <span class="text-xs text-gray-400 line-through">
            {{ $currency }}{{ number_format($original) }}
        </span>
    @endif
</div>
