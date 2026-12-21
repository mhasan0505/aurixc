@props([
    'banner',
])

<div {{ $attributes->merge(['class' => 'relative bg-slate-50 overflow-hidden min-h-[440px] sm:min-h-[520px] lg:min-h-[580px] flex items-center border-b border-slate-200']) }}>
    <!-- Background Image with Clean Solid Backdrop -->
    <div class="absolute inset-0 z-0">
        <img src="{{ $banner->image_path }}" alt="{{ $banner->title }}"
             fetchpriority="high" decoding="async"
             class="w-full h-full object-cover object-right-bottom sm:object-center opacity-30 transform scale-105 transition-transform duration-1000">
        <div class="absolute inset-0 bg-slate-50/80"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-20 lg:py-24 w-full">
        <div class="max-w-2xl space-y-4 sm:space-y-6">
            @if($banner->tag)
                <span class="inline-flex items-center gap-2 bg-slate-900 text-white font-bold text-[10px] sm:text-[11px] tracking-widest uppercase px-3.5 py-1.5 rounded-full shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    {{ $banner->tag }}
                </span>
            @endif

            <h1 class="font-heading text-3xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-[1.15]">
                {{ $banner->title }}
            </h1>

            <p class="text-xs sm:text-sm md:text-base text-slate-600 font-normal leading-relaxed max-w-xl">
                {{ $banner->subtitle }}
            </p>

            <div class="pt-2 sm:pt-4 flex flex-wrap gap-3 sm:gap-4">
                <a href="{{ $banner->button_url }}" class="bg-slate-900 hover:bg-slate-800 text-white font-black text-xs uppercase tracking-wider px-6 sm:px-7 py-3 sm:py-3.5 rounded-xl shadow-sm transition-all duration-200 flex items-center gap-2">
                    <span>{{ $banner->button_text }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="{{ route('lookbook.index') }}" class="border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 font-bold text-xs uppercase tracking-wider px-5 sm:px-6 py-3 sm:py-3.5 rounded-xl transition duration-200 shadow-xs">
                    Tech Buying Guides
                </a>
            </div>
        </div>
    </div>
</div>
