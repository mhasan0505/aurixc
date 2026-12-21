@props([
    'category',
])

<a href="{{ route('shop.index', ['category' => $category->slug]) }}"
   {{ $attributes->merge(['class' => 'group relative block overflow-hidden rounded-2xl shadow-sm hover:shadow-xl aspect-[4/5] bg-slate-900 border border-slate-200 hover:border-slate-900 transition-all duration-500']) }}>
    <img src="{{ $category->imageUrl }}"
         alt="{{ $category->name }}"
         width="600" height="750"
         loading="lazy" decoding="async"
         class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-700">

    <!-- Gradient Scrim Overlay for Clean Legibility -->
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent group-hover:via-slate-950/35 transition duration-300"></div>

    <!-- Top Item Count Pill -->
    @if(isset($category->total_count))
        <div class="absolute top-3.5 left-3.5 z-10">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-slate-900 text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
                {{ $category->total_count }} Items
            </span>
        </div>
    @endif

    <!-- Content Badge & Text -->
    <div class="absolute bottom-0 inset-x-0 p-5 sm:p-6 text-white space-y-1.5">
        <h3 class="font-heading font-extrabold text-xl sm:text-2xl text-white tracking-tight">
            {{ $category->name }}
        </h3>
        <p class="text-[11px] sm:text-xs text-slate-200 font-normal line-clamp-2 leading-relaxed">
            {{ $category->description }}
        </p>
        <div class="pt-1.5 flex items-center gap-1.5 text-[11px] sm:text-xs font-bold text-[#F1C207] group-hover:text-white transition">
            <span>Explore {{ $category->name }}</span>
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </div>
    </div>
</a>
