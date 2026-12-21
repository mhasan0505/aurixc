@props([
    'product',
    'showBadge' => true,
    'priority' => false,
])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-2xl overflow-hidden border border-slate-200 hover:border-slate-400 light-card-shadow hover:shadow-xl transition-all duration-300 flex flex-col justify-between relative']) }}>
    <!-- Product Image Container -->
    <div class="relative aspect-square overflow-hidden bg-slate-50/80 p-3 sm:p-4 flex items-center justify-center">
        <img src="{{ $product->primary_image_url }}" alt="{{ $product->display_name }}"
             width="500" height="500"
             @if($priority)
                 loading="eager"
                 fetchpriority="high"
             @else
                 loading="lazy"
                 decoding="async"
             @endif
             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500 {{ $product->stock <= 0 ? 'grayscale-[50%] opacity-60' : '' }}">
        
        <!-- Left Badge: Discount or New Arrival -->
        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1 z-10">
            @if($showBadge && $product->discount_percentage > 0)
                <span class="bg-rose-600 text-white text-[9px] sm:text-[10px] font-black tracking-wider uppercase px-2 py-0.5 rounded-md shadow-xs">
                    -{{ $product->discount_percentage }}%
                </span>
            @endif
            @if($showBadge && $product->is_new_arrival)
                <span class="bg-[#F1C207] text-slate-950 text-[8px] sm:text-[9px] font-black tracking-wider uppercase px-2 py-0.5 rounded-md shadow-xs">
                    NEW
                </span>
            @endif
        </div>

        <!-- Right Badge: Stock Status -->
        <div class="absolute top-2.5 right-2.5 z-10">
            @if($product->stock <= 0)
                <span class="bg-slate-200 text-slate-700 text-[8px] sm:text-[9px] font-bold uppercase px-2 py-0.5 rounded-md">
                    Sold Out
                </span>
            @else
                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[8px] sm:text-[9px] font-bold uppercase px-2 py-0.5 rounded-md flex items-center gap-1 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    In Stock
                </span>
            @endif
        </div>

        <!-- Hover Overlay View Action (Desktop) -->
        <div class="absolute inset-0 bg-slate-900/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 hidden sm:flex items-center justify-center p-4">
            <a href="{{ route('shop.show', $product->slug) }}" class="bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md transition transform group-hover:translate-y-0 translate-y-2">
                View Details
            </a>
        </div>
    </div>

    <!-- Product Info Details -->
    <div class="p-3 sm:p-4 space-y-2 flex-grow flex flex-col justify-between bg-white">
        <div>
            <div class="flex items-center justify-between text-[10px] sm:text-[11px] mb-1">
                <span class="text-slate-500 font-bold uppercase tracking-wider truncate text-[10px]">
                    {{ $product->category->name ?? 'Aurixc Collection' }}
                </span>
                @if($product->stock > 0)
                    <span class="text-slate-400 text-[9px] sm:text-[10px] shrink-0">
                        {{ $product->stock }} left
                    </span>
                @endif
            </div>

            <h3 class="font-sans font-bold text-xs sm:text-sm text-slate-900 group-hover:text-slate-600 transition line-clamp-2 leading-snug">
                <a href="{{ route('shop.show', $product->slug) }}">{{ $product->display_name }}</a>
            </h3>
        </div>

        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
            <div class="flex items-baseline gap-1.5">
                <span class="text-sm sm:text-base font-black text-slate-900">
                    ৳{{ number_format($product->effective_price) }}
                </span>
                @if($product->sale_price && $product->sale_price < $product->price)
                    <span class="text-[10px] sm:text-xs text-slate-400 line-through">
                        ৳{{ number_format($product->price) }}
                    </span>
                @endif
            </div>

            <a href="{{ route('shop.show', $product->slug) }}" class="p-1.5 sm:p-2 rounded-lg bg-slate-100 hover:bg-[#F1C207] hover:text-slate-950 text-slate-700 transition duration-150 shadow-2xs" title="View details" aria-label="View {{ $product->display_name }}">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</div>
