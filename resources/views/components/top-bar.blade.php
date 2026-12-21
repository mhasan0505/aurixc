@props([
    'message' => 'Free Nationwide Shipping Over ৳3,000 • Fashion, Electronics, Crockeries & Cosmetics • 7-Day Easy Returns',
    'phone' => \App\Models\Setting::get('store_phone', '+880 1700-000000'),
])

<aside aria-label="Announcement" {{ $attributes->merge(['class' => 'bg-slate-950 text-slate-300 text-[11px] py-2 border-b border-slate-800/80 select-none']) }}>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">
        <!-- Live status & Announcement -->
        <div class="flex items-center gap-2 min-w-0 overflow-hidden">
            <span class="relative flex h-2 w-2 shrink-0">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-[#F1C207]"></span>
            </span>
            <p class="truncate font-medium text-slate-200 text-[11px] tracking-tight">
                {{ $message }}
            </p>
        </div>

        <!-- Right Quick Links & Hotline -->
        <div class="flex items-center gap-2 sm:gap-4 text-[11px] shrink-0 font-medium">
            <a href="{{ route('checkout.track') }}" class="text-slate-300 hover:text-white transition-colors hidden sm:flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span>Track Order</span>
            </a>

            <span class="text-slate-700 hidden sm:inline">|</span>

            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-white hover:text-[#F1C207] font-semibold transition-colors flex items-center gap-1.5" title="Call Aurixc Support">
                <svg class="w-3.5 h-3.5 text-[#F1C207] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <span class="font-mono text-[11px]">{{ $phone }}</span>
            </a>
        </div>
    </div>
</aside>
