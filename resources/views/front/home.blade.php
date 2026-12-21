@extends('front.layouts.app')

@section('title', 'Aurixc | Modern Fashion, Electronics, Crockeries & Cosmetics')

@section('content')
    <!-- Editorial Hero Showcase Carousel -->
    <x-hero-carousel :banners="$banners" />

    <!-- Trust Pillars Bar -->
    <section class="bg-white border-b border-slate-200 py-8 text-slate-700 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 text-center">
            <div class="p-4 rounded-2xl bg-stone-50 border border-slate-200/80 space-y-1">
                <div class="w-9 h-9 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center mx-auto mb-1.5 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="font-heading font-bold text-xs sm:text-sm text-slate-900">100% Curated &amp; Authentic</p>
                <p class="text-[10px] sm:text-[11px] text-slate-500">Quality-Checked Across All 4 Departments</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50 border border-slate-200/80 space-y-1">
                <div class="w-9 h-9 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center mx-auto mb-1.5 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="font-heading font-bold text-xs sm:text-sm text-slate-900">Express Nationwide Delivery</p>
                <p class="text-[10px] sm:text-[11px] text-slate-500">Dhaka: 24–48h &bull; Nationwide: 2–4 Days</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50 border border-slate-200/80 space-y-1">
                <div class="w-9 h-9 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center mx-auto mb-1.5 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <p class="font-heading font-bold text-xs sm:text-sm text-slate-900">7-Day Easy Returns</p>
                <p class="text-[10px] sm:text-[11px] text-slate-500">Hassle-Free Replacement &amp; Exchanges</p>
            </div>
            <div class="p-4 rounded-2xl bg-stone-50 border border-slate-200/80 space-y-1">
                <div class="w-9 h-9 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center mx-auto mb-1.5 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <p class="font-heading font-bold text-xs sm:text-sm text-slate-900">Flexible Checkout</p>
                <p class="text-[10px] sm:text-[11px] text-slate-500">COD, bKash, Nagad &amp; Cards via shurjoPay</p>
            </div>
        </div>
    </section>

    <!-- 4-Column Shop by Department Grid -->
    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading
            tag="Curated Departments"
            title="Shop by Category"
            subtitle="Explore thoughtfully curated collections across Fashion, Electronics, Crockeries, and Cosmetics."
            class="mb-8 sm:mb-12"
        />

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6">
            @foreach($categories as $category)
                <x-category-card :category="$category" />
            @endforeach
        </div>
    </section>

    <!-- Interactive Category Spotlight Tabs -->
    @if(!empty($categorySpotlights))
        <section class="py-12 sm:py-16 bg-white border-y border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <x-section-heading
                        tag="Department Highlights"
                        title="Explore Each Collection"
                        subtitle="Switch between Fashion, Electronics, Crockeries, and Cosmetics to discover signature pieces."
                        :center="false"
                    />

                    <!-- Category Filter Pills -->
                    <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Category Spotlight Tabs">
                        @foreach($categories as $cat)
                            <button type="button"
                                    data-spotlight-tab="{{ $cat->slug }}"
                                    class="spotlight-tab-btn px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer {{ $loop->first ? 'bg-slate-950 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach($categories as $cat)
                    <div data-spotlight-panel="{{ $cat->slug }}" class="spotlight-panel {{ $loop->first ? 'block' : 'hidden' }} space-y-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6">
                            @foreach($categorySpotlights[$cat->slug] ?? [] as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>
                        <div class="text-center pt-2">
                            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border border-slate-300 bg-white hover:bg-slate-950 hover:text-white hover:border-slate-950 text-xs font-extrabold uppercase tracking-wider text-slate-900 transition">
                                <span>View All {{ $cat->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Featured Collection -->
    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
            <x-section-heading
                tag="Editors' Picks"
                title="Featured Products"
                subtitle="Our highest-rated pieces across tailoring, wireless audio, kiln-fired tableware, and skincare."
                :center="false"
            />
            <a href="{{ route('shop.index') }}" class="text-xs uppercase tracking-wider font-extrabold text-slate-900 hover:text-black transition flex items-center gap-1.5 shrink-0">
                <span>View Full Catalog</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" :priority="$loop->index < 2" />
            @endforeach
        </div>
    </section>

    <!-- Editorial Lookbook Feature -->
    @if(isset($lookbooks) && $lookbooks->isNotEmpty())
        @php $featuredStory = $lookbooks->first(); @endphp
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
            <div class="relative bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-200 flex flex-col sm:flex-row items-stretch min-h-[240px] sm:min-h-[280px]">
                <div class="sm:w-2/5 relative overflow-hidden bg-slate-100 min-h-[190px] sm:min-h-0">
                    <img src="{{ $featuredStory->display_image }}" alt="{{ $featuredStory->title }}"
                         loading="lazy" decoding="async"
                         class="w-full h-full object-cover object-center">
                </div>

                <div class="sm:w-3/5 flex flex-col justify-center p-6 sm:p-10 space-y-4">
                    <span class="inline-block bg-stone-100 text-slate-800 border border-slate-200 text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full w-fit">
                        {{ $featuredStory->season ?: 'Aurixc Editorial' }}
                    </span>
                    <h2 class="font-heading text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight leading-tight text-slate-900">
                        {{ $featuredStory->title }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 font-normal max-w-xl leading-relaxed">
                        {{ $featuredStory->excerpt ?: 'Explore curated styling notes across fashion, beauty, home dining, and modern tech.' }}
                    </p>
                    <div>
                        <a href="{{ route('lookbook.show', $featuredStory->slug) }}" class="inline-flex items-center gap-2 bg-slate-950 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl shadow-sm transition duration-200">
                            <span>Read Editorial</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- New Arrivals -->
    <section class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
            <x-section-heading
                tag="Just Landed"
                title="New Season Arrivals"
                subtitle="Fresh additions across apparel, studio electronics, stoneware sets, and botanical cosmetics."
                :center="false"
            />
            <a href="{{ route('shop.index', ['sort' => 'newest']) }}" class="text-xs uppercase tracking-wider font-extrabold text-slate-900 hover:text-black transition flex items-center gap-1.5 shrink-0">
                <span>View All New Arrivals</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
            @foreach($newArrivals as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <!-- Welcome Coupon Banner CTA -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
        <div class="bg-slate-950 border border-slate-800 text-white py-12 sm:py-14 px-6 sm:px-12 rounded-3xl text-center space-y-4 shadow-xl relative overflow-hidden">
            <div class="inline-flex items-center gap-2 bg-slate-900 text-slate-300 border border-slate-700/80 text-[10px] sm:text-[11px] font-bold uppercase tracking-widest px-3.5 py-1.5 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F1C207]"></span>
                <span>Welcome to Aurixc</span>
            </div>
            <h2 class="font-heading text-2xl sm:text-4xl font-black text-white tracking-tight">
                Enjoy 10% Off Your First Order
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 font-normal max-w-xl mx-auto leading-relaxed">
                Apply code <span class="text-[#F1C207] font-mono font-bold bg-slate-900 border border-[#F1C207]/40 px-2.5 py-1 rounded-lg">AURIXC10</span> at checkout to save on Fashion, Electronics, Crockeries, and Cosmetics.
            </p>
            <div class="pt-2">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 font-black text-xs uppercase tracking-wider px-7 py-3.5 rounded-xl shadow-lg transition duration-200">
                    <span>Start Shopping</span>
                    <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.spotlight-tab-btn');
        const panels = document.querySelectorAll('.spotlight-panel');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-spotlight-tab');

                tabs.forEach((btn) => {
                    btn.classList.remove('bg-slate-950', 'text-white', 'shadow-sm');
                    btn.classList.add('bg-slate-100', 'text-slate-700');
                });
                tab.classList.remove('bg-slate-100', 'text-slate-700');
                tab.classList.add('bg-slate-950', 'text-white', 'shadow-sm');

                panels.forEach((panel) => {
                    if (panel.getAttribute('data-spotlight-panel') === target) {
                        panel.classList.remove('hidden');
                    } else {
                        panel.classList.add('hidden');
                    }
                });
            });
        });
    });
</script>
@endsection
