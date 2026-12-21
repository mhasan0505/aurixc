@props([
    'status',
    'type' => 'fulfillment',
])

@php
    $normalized = strtolower(trim($status));
    
    if ($type === 'payment') {
        $classes = match($normalized) {
            'paid', 'approved', 'success' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
            'pending' => 'bg-amber-100 text-amber-800 border border-amber-200',
            'failed', 'rejected', 'expired' => 'bg-rose-100 text-rose-800 border border-rose-200',
            'cancelled' => 'bg-slate-200 text-slate-700 border border-slate-300',
            default => 'bg-slate-100 text-slate-800 border border-slate-200',
        };
    } else {
        $classes = match($normalized) {
            'delivered' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
            'shipped' => 'bg-blue-100 text-blue-800 border border-blue-200',
            'processing' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
            'pending' => 'bg-amber-100 text-amber-800 border border-amber-200',
            'cancelled' => 'bg-rose-100 text-rose-800 border border-rose-200',
            default => 'bg-slate-100 text-slate-800 border border-slate-200',
        };
    }
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-md text-[10px] uppercase font-bold tracking-wider {$classes}"]) }}>
    {{ $status }}
</span>
