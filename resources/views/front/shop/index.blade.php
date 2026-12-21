@extends('front.layouts.app')

@section('title', ($selectedCategory ? $selectedCategory->name . ' - ' : '') . 'Catalog | Aurixc')

@section('content')
    <!-- Collection Banner Header -->
    <x-page-header
        tag="Aurixc Catalog"
        :title="$selectedCategory ? $selectedCategory->name : ($selectedBrand ? 'Brand: ' . $selectedBrand : ($selectedType ? $selectedType : 'All Collections'))"
        :subtitle="$selectedCategory ? $selectedCategory->description : ($selectedBrand ? 'Curated authentic products from ' . $selectedBrand . '.' : ($selectedType ? 'Curated collection for ' . $selectedType . ' with 7-day easy returns.' : 'Explore curated Fashion, precision Electronics, artisanal Crockeries, and clean Cosmetics.'))"
    />

    <!-- Shop Content & Filters -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-10">
            <!-- Left Sidebar Filters -->
            <aside class="lg:w-1/4 space-y-5">
                <!-- Search Box -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                    <h3 class="font-heading text-xs uppercase tracking-wider font-extrabold text-slate-900">Search Catalog</h3>
                    <form action="{{ route('shop.index') }}" method="GET" class="relative flex items-center">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Blazer, Earbuds, Stoneware, Serum..."
                               class="w-full text-xs py-2.5 pl-3.5 pr-10 bg-slate-50 text-slate-900 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-slate-900 focus:outline-none leading-normal">
                        <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-900 transition" aria-label="Search">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </form>
                </div>

                <!-- Category Filter -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                    <h3 class="font-heading text-xs uppercase tracking-wider font-extrabold text-slate-900">Categories</h3>
                    <ul class="space-y-1.5 text-xs">
                        <li>
                            <a href="{{ route('shop.index') }}" class="flex justify-between items-center py-2 px-3 rounded-xl transition {{ !request('category') ? 'bg-slate-900 text-white font-bold' : 'text-slate-700 hover:text-slate-900 hover:bg-slate-50' }}">
                                <span>All Products</span>
                            </a>
                        </li>
                        @if(isset($parentCategories) && $parentCategories->isNotEmpty())
                            @foreach($parentCategories as $pCat)
                                @php
                                    $isParentActive = request('category') == $pCat->slug;
                                    $hasActiveChild = $pCat->children->contains('slug', request('category'));
                                    $isOpen = $isParentActive || $hasActiveChild;
                                @endphp
                                <li class="space-y-1">
                                    <div class="flex items-center justify-between py-1.5 px-2.5 rounded-xl transition {{ $isParentActive ? 'bg-slate-900 text-white font-bold' : ($hasActiveChild ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-800 hover:bg-slate-50 font-semibold') }}">
                                        <a href="{{ route('shop.index', ['category' => $pCat->slug]) }}" class="flex-grow flex items-center justify-between">
                                            <span>{{ $pCat->name }}</span>
                                            <span class="text-[10px] ml-2 {{ $isParentActive ? 'text-slate-300' : 'text-slate-500' }}">({{ $pCat->total_count ?? $pCat->products_count }})</span>
                                        </a>
                                    </div>
                                    @if($pCat->children->isNotEmpty())
                                        <ul class="pl-3 pr-1 py-1 space-y-0.5 border-l-2 border-slate-200 ml-3.5 text-[11px] {{ $isOpen ? 'block' : 'hidden sm:block' }}">
                                            @foreach($pCat->children as $child)
                                                @php $isChildActive = request('category') == $child->slug; @endphp
                                                <li>
                                                    <a href="{{ route('shop.index', ['category' => $child->slug]) }}"
                                                       class="flex justify-between items-center py-1 px-2 rounded-lg transition {{ $isChildActive ? 'bg-[#F1C207] text-slate-950 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                                        <span>{{ $child->name }}</span>
                                                        <span class="text-[9px] {{ $isChildActive ? 'text-slate-900 font-bold' : 'text-slate-400' }}">({{ $child->products_count }})</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        @else
                            @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('shop.index', ['category' => $cat->slug]) }}"
                                       class="flex justify-between items-center py-2 px-3 rounded-xl transition {{ request('category') == $cat->slug ? 'bg-slate-900 text-white font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-[10px] {{ request('category') == $cat->slug ? 'text-slate-300' : 'text-slate-400' }}">({{ $cat->products_count }})</span>
                                    </a>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Trust Guarantee Card -->
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-2 text-xs">
                    <span class="text-slate-900 font-extrabold text-[11px] uppercase tracking-wider flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        Official Guarantee
                    </span>
                    <p class="text-slate-600 text-[11px] leading-relaxed">
                        Every item is curated and quality-checked by Aurixc with a <strong>7-Day Easy Return Policy</strong>.
                    </p>
                    <p class="text-slate-500 text-[10px]">
                        Hotline: <strong class="text-slate-800 font-mono">{{ \App\Models\Setting::get('store_phone', '+880 1700-000000') }}</strong>
                    </p>
                </div>

                <!-- Reset Filters Button -->
                @if(request()->hasAny(['category', 'search', 'sort', 'brand', 'type', 'gender']))
                    <a href="{{ route('shop.index') }}" class="block text-center text-xs text-rose-600 hover:text-rose-700 font-bold py-2">
                        Reset All Filters &times;
                    </a>
                @endif
            </aside>

            <!-- Right Products Section -->
            <section class="lg:w-3/4 space-y-6">
                <!-- Top Sorting Bar -->
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row justify-between items-center gap-3 text-xs">
                    <p class="text-slate-600">
                        Showing <span class="font-bold text-slate-900">{{ $products->total() }}</span> genuine products
                    </p>
                    <div class="flex items-center space-x-2">
                        <span class="text-slate-500 font-medium">Sort By:</span>
                        <form method="GET" action="{{ route('shop.index') }}" id="sortForm">
                            @foreach(request()->except('sort') as $key => $val)
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endforeach
                            <select name="sort" onchange="document.getElementById('sortForm').submit()"
                                    class="border border-slate-200 rounded-xl px-3 py-1.5 focus:ring-2 focus:ring-slate-900 focus:outline-none bg-slate-50 text-slate-800 text-xs font-medium">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Drops</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Products Grid: Responsive 2-column mobile, 3-column desktop -->
                @if($products->isEmpty())
                    <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 shadow-sm space-y-4">
                        <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="font-heading text-xl text-slate-900 font-bold">No products match your criteria</h3>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">Try clearing your filters or search keywords to explore Fashion, Electronics, Crockeries, and Cosmetics.</p>
                        <div class="pt-2">
                            <a href="{{ route('shop.index') }}" class="inline-block bg-slate-900 hover:bg-black text-white font-extrabold text-xs uppercase tracking-wider px-6 py-2.5 rounded-xl shadow transition">
                                View All Products
                            </a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
                        @foreach($products as $product)
                            <x-product-card :product="$product" :priority="$loop->index < 3" />
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
