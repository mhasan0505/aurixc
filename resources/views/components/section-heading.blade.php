@props([
    'tag' => null,
    'title',
    'subtitle' => null,
    'center' => true,
])

<div {{ $attributes->merge(['class' => ($center ? 'text-center max-w-2xl mx-auto' : 'max-w-2xl') . ' space-y-2']) }}>
    @if($tag)
        <span class="text-[11px] uppercase tracking-widest text-slate-500 font-extrabold block">
            {{ $tag }}
        </span>
    @endif
    <h2 class="font-heading text-2xl sm:text-3xl lg:text-4xl text-slate-900 tracking-tight font-black">
        {{ $title }}
    </h2>
    @if($subtitle)
        <p class="text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
    @if($center)
        <div class="w-8 h-0.5 bg-[#F1C207] rounded-full mx-auto mt-3"></div>
    @endif
</div>
