@extends('front.layouts.app')

@section('title', $product->display_name . ' | Aurixc')

@section('content')
    <!-- Breadcrumb -->
    <nav class="bg-slate-100/80 border-b border-slate-200 py-3 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center space-x-2 overflow-x-auto whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-slate-900 transition">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-slate-900 transition">Shop</a>
            <span>/</span>
            @if($product->category)
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-slate-900 transition">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-slate-900 font-semibold truncate max-w-[180px] sm:max-w-xs">{{ $product->display_name }}</span>
        </div>
    </nav>

    <!-- Product Details Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            <!-- Product Gallery Column -->
            <div class="space-y-4">
                <div class="relative aspect-square bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm p-4 sm:p-8 flex items-center justify-center">
                    <img id="mainImage" src="{{ $product->primary_image_url }}" alt="{{ $product->display_name }}"
                         width="700" height="700" fetchpriority="high" decoding="async"
                         class="w-full h-full object-contain transition duration-300 {{ $product->stock <= 0 ? 'grayscale-[40%]' : '' }}">
                    
                    @if($product->stock <= 0)
                        <div class="absolute inset-0 bg-white/80 backdrop-blur-[2px] flex flex-col items-center justify-center pointer-events-none p-4 text-center">
                            <span class="bg-rose-600 text-white font-bold text-xs uppercase tracking-widest px-4 py-2 rounded-xl shadow">
                                Out of Stock
                            </span>
                            <span class="text-rose-700 text-xs mt-1.5 font-medium">Restocking Soon</span>
                        </div>
                    @endif
                </div>

                @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-2.5">
                        @foreach($product->images as $img)
                            <button type="button" onclick="document.getElementById('mainImage').src='{{ $img->image_path }}'"
                                     class="aspect-square rounded-xl bg-slate-50 border border-slate-200 p-2 overflow-hidden hover:border-slate-900 focus:outline-none focus:border-slate-900 transition">
                                <img src="{{ $img->image_path }}" alt="Gallery thumbnail"
                                     width="150" height="150" loading="lazy" decoding="async"
                                     class="w-full h-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Purchase & Specifications Column -->
            <div class="space-y-6">
                <div>
                    <span class="text-xs uppercase tracking-wider text-slate-500 font-bold block mb-1">
                        {{ $product->category->name ?? 'Gadget & Tech' }}
                    </span>
                    <h1 class="font-heading text-2xl sm:text-3xl text-slate-900 font-extrabold leading-snug">
                        {{ $product->display_name }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-2 sm:gap-4 mt-2 text-xs text-slate-500">
                        <p>SKU: <strong class="text-slate-800 font-mono">{{ $product->sku }}</strong></p>
                        <span>&bull;</span>
                        <p>Brand: <strong class="text-slate-900 font-semibold">{{ $product->brand ?: 'Zahid Verified' }}</strong></p>
                    </div>
                </div>

                <!-- Price Block -->
                <div class="flex items-baseline space-x-3 border-b border-slate-200 pb-4">
                    <span class="text-3xl sm:text-4xl font-extrabold text-slate-900">
                        ৳{{ number_format($product->effective_price) }}
                    </span>
                    @if($product->sale_price && $product->sale_price < $product->price)
                        <span class="text-base text-slate-400 line-through">
                            ৳{{ number_format($product->price) }}
                        </span>
                        <span class="bg-rose-50 text-rose-700 border border-rose-200 font-bold text-xs px-2.5 py-0.5 rounded-full">
                            Save {{ $product->discount_percentage }}%
                        </span>
                    @endif
                </div>

                <!-- Stock Status Box -->
                <div class="p-3.5 sm:p-4 rounded-xl border {{ $product->stock > 0 ? 'bg-emerald-50/70 border-emerald-200 text-emerald-800' : 'bg-rose-50/70 border-rose-200 text-rose-800' }} flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $product->stock > 0 ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                        <span class="font-bold uppercase tracking-wider text-[11px]">Availability:</span>
                        <span class="font-medium">
                            @if($product->stock > 0)
                                In Stock &bull; <strong>{{ $product->stock }} units ready to ship</strong>
                            @else
                                Unavailable &bull; <strong>Currently Out of Stock</strong>
                            @endif
                        </span>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider px-2.5 py-1 rounded-md {{ $product->stock > 0 ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                        {{ $product->stock > 0 ? 'Ready To Dispatch' : 'Sold Out' }}
                    </span>
                </div>

                <!-- Short Description -->
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                    {{ $product->short_description ?: $product->description }}
                </p>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-5 pt-2">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Size / Variant Selector -->
                    @if(!empty($product->sizes))
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-700 font-bold mb-2">
                                Select Variant / Capacity:
                            </label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->sizes as $idx => $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="size" value="{{ $size }}" {{ $idx === 0 ? 'checked' : '' }} class="peer sr-only">
                                        <div class="px-3.5 py-2 border border-slate-200 bg-white rounded-xl text-xs text-slate-700 peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white hover:border-slate-300 transition text-center min-w-[3.5rem] font-semibold shadow-sm">
                                            {{ $size }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Color Selector -->
                    @if(!empty($product->colors))
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-700 font-bold mb-2">
                                Select Color / Finish:
                            </label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->colors as $cIdx => $color)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="color" value="{{ $color }}" {{ $cIdx === 0 ? 'checked' : '' }} class="peer sr-only">
                                        <div class="px-3.5 py-2 border border-slate-200 bg-white rounded-xl text-xs text-slate-700 peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white hover:border-slate-300 transition font-semibold shadow-sm">
                                            {{ $color }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Quantity Stepper -->
                    <div class="flex items-center space-x-3">
                        <label class="text-xs uppercase tracking-wider text-slate-700 font-bold">
                            Quantity:
                        </label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                               {{ $product->stock <= 0 ? 'disabled' : '' }}
                                class="w-20 text-center bg-white border border-slate-300 rounded-xl py-2 text-xs text-slate-900 focus:ring-2 focus:ring-slate-900 focus:border-slate-900 focus:outline-none disabled:bg-slate-100 disabled:text-slate-400 font-bold shadow-sm">
                        <span class="text-[11px] text-slate-500">
                            @if($product->stock > 0)
                                Maximum {{ $product->stock }} units per order
                            @endif
                        </span>
                    </div>

                    <!-- Action Button -->
                    <div class="pt-2">
                        @if($product->stock > 0)
                            <button type="submit" class="w-full bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 font-black text-xs uppercase tracking-wider py-3.5 sm:py-4 rounded-xl shadow-md hover:shadow-lg transition duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                <span>Add to Shopping Cart</span>
                            </button>
                        @else
                            <button type="button" disabled class="w-full bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed font-bold text-xs uppercase tracking-wider py-3.5 sm:py-4 rounded-xl flex items-center justify-center space-x-2">
                                <span>Currently Out of Stock</span>
                            </button>
                        @endif
                    </div>
                </form>

                <!-- Accordion Brand & Tech Details -->
                <div class="border-t border-slate-200 pt-6 space-y-4 text-xs">
                    <details class="group border-b border-slate-200 pb-3" open>
                        <summary class="cursor-pointer font-heading text-sm font-bold text-slate-900 flex justify-between items-center">
                            <span>Technical Specifications &amp; Features</span>
                            <span class="text-slate-500 group-open:rotate-180 transition">&darr;</span>
                        </summary>
                        <div class="pt-3 text-slate-600 leading-relaxed space-y-2 whitespace-pre-line">
                            {{ $product->description }}
                            @if($product->material)
                                <p class="pt-2"><strong class="text-slate-800">Build Material:</strong> {{ $product->material }}</p>
                            @endif
                            @if($product->fabric_details)
                                <p><strong class="text-slate-800">Warranty Term:</strong> {{ $product->fabric_details }}</p>
                            @endif
                            @if($product->care_instructions)
                                <p><strong class="text-slate-800">Usage Note:</strong> {{ $product->care_instructions }}</p>
                            @endif
                        </div>
                    </details>

                    <details class="group border-b border-slate-200 pb-3" open>
                        <summary class="cursor-pointer font-heading text-sm font-bold text-slate-900 flex justify-between items-center">
                            <span>Nationwide Delivery &amp; Warranty Policy</span>
                            <span class="text-slate-500 group-open:rotate-180 transition">&darr;</span>
                        </summary>
                        <div class="pt-3 text-slate-600 leading-relaxed space-y-2">
                            <p>• <strong>Natore &amp; Rajshahi Division:</strong> Fast express delivery within <strong>1 to 2 days</strong>.</p>
                            <p>• <strong>Nationwide (Dhaka, Chittagong &amp; All Districts):</strong> Courier delivery within <strong>2 to 4 days</strong>.</p>
                            <p>• <strong>Free Shipping:</strong> Free delivery on all gadget orders over <strong>৳2,000</strong>.</p>
                            <p>• <strong>7-Day Replacement Warranty:</strong> Any manufacturing defect or technical failure is covered by an instant replacement within 7 days of delivery.</p>
                        </div>
                    </details>
                </div>
            </div>
        </div>

        <!-- Verified Reviews Section -->
        <div class="mt-14 pt-10 border-t border-slate-200">
            <x-section-heading tag="Customer Feedback" title="Verified Tech Reviews" />

            @if($product->reviews->isEmpty())
                <p class="text-xs text-slate-500 italic mt-6 text-center">Be the first to review this gadget.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mt-6">
                    @foreach($product->reviews as $rev)
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">{{ $rev->customer_name }}</h4>
                                    <span class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1">
                                        ✓ Verified Buyer
                                    </span>
                                </div>
                                <div class="flex text-amber-500 text-xs">
                                    @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                </div>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $rev->comment }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-16 pt-10 border-t border-slate-200">
                <x-section-heading tag="Recommended Gear" title="You May Also Need" :center="true" class="mb-8" />

                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">
                    @foreach($relatedProducts as $rel)
                        <x-product-card :product="$rel" :showBadge="false" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection

