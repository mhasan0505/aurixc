@props([
    'lookbook',
])

<article {{ $attributes->merge(['class' => 'group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition duration-300 flex flex-col justify-between']) }}>
    <div class="aspect-[16/10] overflow-hidden bg-slate-100 relative">
        <img src="{{ $lookbook->display_image }}" alt="{{ $lookbook->title }}"
             width="800" height="500" loading="lazy" decoding="async"
             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @if($lookbook->season)
            <span class="absolute top-4 left-4 bg-white/95 text-slate-900 text-[10px] uppercase tracking-wider font-extrabold px-3 py-1 rounded-full backdrop-blur border border-slate-200 shadow-sm">
                {{ $lookbook->season }}
            </span>
        @endif
    </div>
    <div class="p-6 sm:p-8 space-y-3 flex-1 flex flex-col justify-between">
        <div class="space-y-2">
            <h2 class="font-heading text-xl sm:text-2xl text-slate-900 font-bold group-hover:text-slate-700 transition">
                <a href="{{ route('lookbook.show', $lookbook->slug) }}">{{ $lookbook->title }}</a>
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed line-clamp-3">
                {{ $lookbook->excerpt ?: $lookbook->description }}
            </p>
        </div>
        <div class="pt-4 border-t border-slate-100 flex justify-between items-center text-xs">
            <span class="text-slate-900 uppercase tracking-wider font-extrabold text-[10px]">Tech Guide</span>
            <a href="{{ route('lookbook.show', $lookbook->slug) }}" class="font-bold text-slate-900 hover:text-black transition flex items-center gap-1">
                Read Guide &rarr;
            </a>
        </div>
    </div>
</article>
