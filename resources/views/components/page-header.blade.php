@props([
    'tag' => null,
    'title',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'bg-slate-50 text-slate-900 py-10 sm:py-14 border-b border-slate-200']) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
        @if($tag)
            <span class="text-[11px] uppercase tracking-widest text-slate-500 font-extrabold block">
                {{ $tag }}
            </span>
        @endif

        <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight">
            {{ $title }}
        </h1>

        @if($subtitle)
            <p class="text-xs sm:text-sm text-slate-600 max-w-xl mx-auto leading-relaxed font-normal">
                {{ $subtitle }}
            </p>
        @endif

        {{ $slot }}
    </div>
</div>
