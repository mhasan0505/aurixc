@props([
    'cartCount' => count(session('cart', [])),
])

@php
    $navCategories = [
        [
            'name' => 'Fashion',
            'slug' => 'fashion',
            'desc' => 'Tailored apparel, leather bags & footwear',
            'subs' => [
                ['name' => 'Apparel & Outerwear', 'slug' => 'fashion-apparel'],
                ['name' => 'Bags & Leather Goods', 'slug' => 'fashion-bags'],
                ['name' => 'Footwear', 'slug' => 'fashion-footwear'],
            ],
        ],
        [
            'name' => 'Electronics',
            'slug' => 'electronics',
            'desc' => 'ANC audio, 65W GaN chargers & power banks',
            'subs' => [
                ['name' => 'Audio & Earphones', 'slug' => 'electronics-audio'],
                ['name' => 'Chargers & Power', 'slug' => 'electronics-power'],
                ['name' => 'Smart Accessories', 'slug' => 'electronics-accessories'],
            ],
        ],
        [
            'name' => 'Crockeries',
            'slug' => 'crockeries',
            'desc' => 'Stoneware dinnerware & bone china tea sets',
            'subs' => [
                ['name' => 'Dinnerware Sets', 'slug' => 'crockeries-dinnerware'],
                ['name' => 'Tea & Coffee Sets', 'slug' => 'crockeries-tea-coffee'],
                ['name' => 'Serving & Tableware', 'slug' => 'crockeries-serving'],
            ],
        ],
        [
            'name' => 'Cosmetics',
            'slug' => 'cosmetics',
            'desc' => 'Vitamin C serums, matte lipsticks & EDP',
            'subs' => [
                ['name' => 'Skincare & Serums', 'slug' => 'cosmetics-skincare'],
                ['name' => 'Makeup & Lip Care', 'slug' => 'cosmetics-makeup'],
                ['name' => 'Fragrance & Body', 'slug' => 'cosmetics-fragrance'],
            ],
        ],
    ];
@endphp

<!-- Main Header Bar -->
<header {{ $attributes->merge(['class' => 'bg-white/95 backdrop-blur-md text-slate-800 sticky top-0 z-30 border-b border-slate-200/90 select-none']) }}>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-3 sm:gap-5 w-full">

            <!-- Mobile Hamburger Toggle -->
            <div class="flex items-center xl:hidden shrink-0">
                <button type="button" id="mobile-menu-open-btn" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 w-9 h-9 flex items-center justify-center rounded-xl transition duration-150 focus:outline-none" aria-label="Open Navigation Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Aurixc Geometric Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0 py-1" title="Aurixc Store">
                <span class="w-9 h-9 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center shadow-xs group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3L4 20h3.5l1.7-3.8h5.6L16.5 20H20L12 3z"/>
                        <path d="M10.4 13.2L12 9.4l1.6 3.8"/>
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="font-heading text-lg sm:text-xl font-black tracking-tight text-slate-950 block">AURIXC</span>
                    <span class="text-[9px] uppercase tracking-[0.22em] text-slate-500 font-bold hidden sm:block">Modern Commerce</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden xl:flex items-center gap-1 2xl:gap-2 text-xs 2xl:text-[13px] font-semibold text-slate-700 whitespace-nowrap">
                <!-- Shop All Mega Menu -->
                <div class="relative group">
                    <a href="{{ route('shop.index') }}" class="flex items-center gap-1 px-2.5 py-2 rounded-lg hover:text-slate-950 hover:bg-slate-100/80 transition {{ request()->routeIs('shop.index') && !request('category') ? 'text-slate-950 font-bold bg-slate-100' : '' }}">
                        <span>Categories</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-900 group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>

                    <div class="absolute left-0 top-full pt-2 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 z-50 pointer-events-none group-hover:pointer-events-auto">
                        <div class="w-[560px] bg-white rounded-2xl shadow-xl shadow-slate-900/10 border border-slate-200/90 p-5 grid grid-cols-2 gap-3">
                            @foreach($navCategories as $cat)
                                <a href="{{ route('shop.index', ['category' => $cat['slug']]) }}" class="flex flex-col justify-between p-3.5 rounded-xl hover:bg-slate-50 border border-slate-100 hover:border-slate-300 transition group/item">
                                    <div>
                                        <span class="text-[10px] uppercase tracking-widest font-bold text-amber-600">Department</span>
                                        <h4 class="font-heading font-extrabold text-slate-950 text-sm mt-0.5">{{ $cat['name'] }}</h4>
                                        <p class="text-[11px] text-slate-500 font-normal leading-snug mt-1">{{ $cat['desc'] }}</p>
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-900 mt-2.5 inline-flex items-center gap-1 group-hover/item:translate-x-0.5 transition">
                                        Shop {{ $cat['name'] }} &rarr;
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 4 Primary Category Dropdowns -->
                @foreach($navCategories as $cat)
                    @php
                        $isActiveCat = request('category') === $cat['slug'] || collect($cat['subs'])->contains('slug', request('category'));
                    @endphp
                    <div class="relative group">
                        <a href="{{ route('shop.index', ['category' => $cat['slug']]) }}"
                           class="flex items-center gap-1 px-2.5 py-2 rounded-lg hover:text-slate-950 hover:bg-slate-100/80 transition {{ $isActiveCat ? 'text-slate-950 font-bold bg-slate-100' : '' }}">
                            <span>{{ $cat['name'] }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-slate-900 group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </a>

                        <div class="absolute left-0 top-full pt-2 opacity-0 invisible translate-y-1 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 z-50 pointer-events-none group-hover:pointer-events-auto">
                            <div class="w-64 bg-white rounded-2xl shadow-xl shadow-slate-900/10 border border-slate-200/90 p-4 space-y-1">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 px-2.5 block mb-2">{{ $cat['name'] }} Collections</span>
                                @foreach($cat['subs'] as $sub)
                                    <a href="{{ route('shop.index', ['category' => $sub['slug']]) }}" class="block px-2.5 py-2 rounded-lg text-xs text-slate-700 hover:text-slate-950 hover:bg-slate-100 font-medium transition">
                                        {{ $sub['name'] }}
                                    </a>
                                @endforeach
                                <div class="pt-2 mt-1 border-t border-slate-100">
                                    <a href="{{ route('shop.index', ['category' => $cat['slug']]) }}" class="block px-2.5 py-1.5 text-xs font-bold text-slate-950 hover:underline">
                                        All {{ $cat['name'] }} &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Editorial Lookbooks -->
                <a href="{{ route('lookbook.index') }}" class="px-2.5 py-2 rounded-lg hover:text-slate-950 hover:bg-slate-100/80 transition {{ request()->routeIs('lookbook.*') ? 'text-slate-950 font-bold bg-slate-100' : '' }}">
                    Lookbooks
                </a>
            </nav>

            <!-- Right Action Bar: Search, Account, Shopping Bag -->
            <div class="flex items-center gap-1.5 sm:gap-2.5 text-slate-700 shrink-0 ml-auto">
                <!-- Desktop Search Form -->
                <form action="{{ route('shop.index') }}" method="GET" class="hidden sm:block m-0">
                    <div class="relative flex items-center">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" name="search" placeholder="Search fashion, tech, beauty..." value="{{ request('search') }}"
                               class="bg-slate-100/90 text-xs text-slate-900 placeholder-slate-400 rounded-full pl-9 pr-4 h-9 focus:outline-none focus:bg-white focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 border border-slate-200/80 w-36 md:w-44 2xl:w-56 focus:w-52 2xl:focus:w-64 transition-all duration-200 leading-none">
                    </div>
                </form>

                <!-- Mobile Search Toggle -->
                <button type="button" id="mobile-search-toggle-btn" class="text-slate-700 hover:text-slate-900 hover:bg-slate-100 w-9 h-9 flex items-center justify-center rounded-xl transition sm:hidden shrink-0" aria-label="Toggle Search Bar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                <!-- Customer Account / Admin Shortcut -->
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden md:inline-flex items-center gap-1 h-9 px-3 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 text-xs font-bold transition shrink-0" title="Admin CMS">
                            CMS
                        </a>
                    @endif
                    <a href="{{ route('account.dashboard') }}" class="hover:text-slate-900 transition flex items-center h-9 px-2.5 rounded-xl hover:bg-slate-100/80 shrink-0" title="My Account">
                        <svg class="w-5 h-5 text-slate-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="hidden 2xl:inline text-xs font-semibold text-slate-800 ml-1.5">Account</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-slate-900 transition flex items-center gap-1.5 h-9 px-2.5 sm:px-3 rounded-xl hover:bg-slate-100/80 shrink-0" title="Sign In">
                        <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 text-slate-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="hidden sm:inline text-xs font-semibold text-slate-800">Sign In</span>
                    </a>
                @endauth

                <!-- Shopping Bag -->
                <a href="{{ route('cart.index') }}" class="bg-slate-950 hover:bg-slate-800 text-white transition relative flex items-center h-9 px-3 rounded-xl group shrink-0 shadow-xs" title="Shopping Bag">
                    <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 group-hover:scale-105 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="hidden sm:inline text-xs font-bold ml-1.5">Bag</span>
                    @if($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 bg-[#F1C207] text-slate-950 font-black text-[10px] w-5 h-5 rounded-full flex items-center justify-center ring-2 ring-white shadow-xs">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Mobile Expandable Search Bar -->
        <div id="mobile-search-bar" class="hidden pb-3 pt-1 border-t border-slate-100 sm:hidden">
            <form action="{{ route('shop.index') }}" method="GET" class="relative flex items-center">
                <input type="text" name="search" placeholder="Search fashion, electronics, crockeries, cosmetics..." value="{{ request('search') }}"
                       class="w-full bg-slate-100 text-xs text-slate-900 placeholder-slate-400 rounded-xl pl-3.5 pr-10 py-2.5 border border-slate-200 focus:bg-white focus:outline-none focus:border-slate-900">
                <button type="submit" class="absolute right-2.5 text-slate-500 hover:text-slate-900" aria-label="Search">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
        </div>
    </div>
</header>

<!-- Mobile Off-Canvas Navigation Drawer -->
<div id="mobile-drawer-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 hidden opacity-0 transition-opacity duration-300 xl:hidden" aria-hidden="true"></div>
<aside id="mobile-drawer" class="fixed inset-y-0 left-0 w-80 max-w-[85vw] bg-white z-50 shadow-2xl -translate-x-full transition-transform duration-300 ease-out flex flex-col xl:hidden" aria-label="Mobile Navigation">
    <div class="p-4 border-b border-slate-200 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-slate-950 text-[#F1C207] flex items-center justify-center font-heading font-black text-sm">A</span>
            <span class="font-heading font-black text-base text-slate-950 tracking-tight">AURIXC</span>
        </a>
        <button type="button" id="mobile-drawer-close-btn" class="p-1.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition" aria-label="Close Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto p-4 space-y-2 text-xs">
        <a href="{{ route('shop.index') }}" class="block px-3 py-2.5 rounded-xl bg-slate-950 text-white font-bold">
            Shop All Collections
        </a>

        @foreach($navCategories as $cat)
            <div class="border border-slate-200/80 rounded-xl overflow-hidden">
                <button type="button" class="drawer-accordion-btn w-full flex items-center justify-between px-3.5 py-2.5 bg-slate-50/70 font-bold text-slate-900 text-left">
                    <span>{{ $cat['name'] }}</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="hidden bg-white px-3 py-2 space-y-1 border-t border-slate-100">
                    @foreach($cat['subs'] as $sub)
                        <a href="{{ route('shop.index', ['category' => $sub['slug']]) }}" class="block px-2 py-1.5 rounded-lg text-slate-600 hover:text-slate-950 hover:bg-slate-50">
                            {{ $sub['name'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('shop.index', ['category' => $cat['slug']]) }}" class="block px-2 py-1.5 font-bold text-slate-950">
                        View All {{ $cat['name'] }} &rarr;
                    </a>
                </div>
            </div>
        @endforeach

        <div class="pt-3 border-t border-slate-200 space-y-1">
            <a href="{{ route('lookbook.index') }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 font-semibold">Editorial Lookbooks</a>
            <a href="{{ route('checkout.track') }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 font-semibold">Track Order</a>
            <a href="{{ route('page.about') }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 font-semibold">About Aurixc</a>
            <a href="{{ route('page.contact') }}" class="block px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-50 font-semibold">Contact Support</a>
        </div>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('mobile-menu-open-btn');
        const closeBtn = document.getElementById('mobile-drawer-close-btn');
        const drawer = document.getElementById('mobile-drawer');
        const backdrop = document.getElementById('mobile-drawer-backdrop');
        const searchBtn = document.getElementById('mobile-search-toggle-btn');
        const searchBar = document.getElementById('mobile-search-bar');

        function openDrawer() {
            if (!drawer || !backdrop) return;
            drawer.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            requestAnimationFrame(() => backdrop.classList.remove('opacity-0'));
            document.body.classList.add('overflow-hidden');
        }

        function closeDrawer() {
            if (!drawer || !backdrop) return;
            drawer.classList.add('-translate-x-full');
            backdrop.classList.add('opacity-0');
            setTimeout(() => backdrop.classList.add('hidden'), 300);
            document.body.classList.remove('overflow-hidden');
        }

        if (openBtn) openBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        if (backdrop) backdrop.addEventListener('click', closeDrawer);

        if (searchBtn && searchBar) {
            searchBtn.addEventListener('click', () => searchBar.classList.toggle('hidden'));
        }

        document.querySelectorAll('.drawer-accordion-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const panel = btn.nextElementSibling;
                const icon = btn.querySelector('svg');
                if (panel) panel.classList.toggle('hidden');
                if (icon) icon.classList.toggle('rotate-180');
            });
        });
    });
</script>
