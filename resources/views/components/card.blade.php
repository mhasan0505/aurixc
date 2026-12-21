@props([
    'padding' => 'p-6',
    'rounded' => 'rounded-2xl',
    'shadow' => 'shadow-sm',
    'border' => 'border border-slate-200',
    'bg' => 'bg-white',
])

<div {{ $attributes->merge(['class' => "{$bg} {$rounded} {$border} {$shadow} {$padding}"]) }}>
    {{ $slot }}
</div>
