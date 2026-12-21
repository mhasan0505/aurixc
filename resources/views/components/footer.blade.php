@props([
    'storeName' => \App\Models\Setting::get('store_name', 'Aurixc'),
    'storeAddress' => \App\Models\Setting::get('store_address', 'House 24, Road 11, Banani, Dhaka 1213, Bangladesh'),
    'storePhone' => \App\Models\Setting::get('store_phone', '+880 1700-000000'),
    'storeEmail' => \App\Models\Setting::get('store_email', 'support@aurixc.com'),
    'tradeLicense' => \App\Models\Setting::get('trade_license_no', 'TRAD/DNCC/048291/2026'),
])

<footer {{ $attributes->merge(['class' => 'bg-white text-slate-600 border-t border-slate-200 pt-12 pb-8 relative overflow-hidden text-xs']) }}>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-10">

        <!-- 1. Trust Strip -->
        <div class="bg-stone-50 p-6 rounded-2xl border border-slate-200 grid grid-cols-2 md:grid-cols-4 gap-6 text-center md:text-left">
            <div class="space-y-1">
                <span class="text-[11px] uppercase tracking-wider text-slate-900 font-extrabold block">Fast Nationwide Delivery</span>
                <p class="text-slate-600 text-xs font-medium">Dhaka: 1–2 Days &bull; Nationwide: 2–4 Days</p>
            </div>
            <div class="space-y-1">
                <span class="text-[11px] uppercase tracking-wider text-slate-900 font-extrabold block">7-Day Easy Returns</span>
                <p class="text-slate-600 text-xs font-medium">Hassle-Free Exchanges &amp; Brand Warranty</p>
            </div>
            <div class="space-y-1">
                <span class="text-[11px] uppercase tracking-wider text-slate-900 font-extrabold block">100% Curated Authenticity</span>
                <p class="text-slate-600 text-xs font-medium">Fashion, Electronics, Crockeries &amp; Cosmetics</p>
            </div>
            <div class="space-y-1">
                <span class="text-[11px] uppercase tracking-wider text-slate-900 font-extrabold block">Secure Payments</span>
                <p class="text-slate-600 text-xs font-medium">Cash on Delivery, Cards &amp; Mobile Banking</p>
            </div>
        </div>

        <!-- 2. Main 4-Column Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10 text-center md:text-left items-start">

            <!-- Col 1: Brand & Contact -->
            <div class="space-y-3 flex flex-col items-center md:items-start">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group" title="{{ $storeName }}">
                    <span class="w-9 h-9 rounded-xl bg-slate-950 text-[#F1C207] flex items-center justify-center font-heading font-black text-base">A</span>
                    <div class="text-left leading-none">
                        <span class="font-heading text-lg font-black tracking-tight text-slate-950 block">AURIXC</span>
                        <span class="text-[9px] uppercase tracking-[0.22em] text-slate-500 font-bold">Modern Commerce</span>
                    </div>
                </a>
                <p class="text-[11px] text-slate-600 leading-relaxed max-w-sm">
                    Your modern multi-category lifestyle destination bringing together tailored Fashion, precision Electronics, artisanal Crockeries, and clean Cosmetics.
                </p>
                <div class="pt-1 space-y-1.5 text-[11px]">
                    <p><span class="text-slate-400">Hotline:</span> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $storePhone) }}" class="text-slate-900 hover:text-slate-700 font-bold transition">{{ $storePhone }}</a></p>
                    <p><span class="text-slate-400">Email:</span> <a href="mailto:{{ $storeEmail }}" class="text-slate-900 hover:text-slate-700 transition">{{ $storeEmail }}</a></p>
                </div>
            </div>

            <!-- Col 2: Core Categories -->
            <div class="space-y-3 flex flex-col items-center md:items-start">
                <h4 class="text-xs uppercase tracking-wider font-extrabold text-slate-900">Departments</h4>
                <ul class="space-y-2 text-[11px] text-slate-600 font-medium">
                    <li><a href="{{ route('shop.index', ['category' => 'fashion']) }}" class="hover:text-slate-950 transition">Fashion &amp; Apparel</a></li>
                    <li><a href="{{ route('shop.index', ['category' => 'electronics']) }}" class="hover:text-slate-950 transition">Electronics &amp; Audio</a></li>
                    <li><a href="{{ route('shop.index', ['category' => 'crockeries']) }}" class="hover:text-slate-950 transition">Crockeries &amp; Tableware</a></li>
                    <li><a href="{{ route('shop.index', ['category' => 'cosmetics']) }}" class="hover:text-slate-950 transition">Cosmetics &amp; Skincare</a></li>
                    <li><a href="{{ route('lookbook.index') }}" class="hover:text-slate-950 transition">Editorial Lookbooks</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-slate-950 font-bold transition">Browse Full Catalog &rarr;</a></li>
                </ul>
            </div>

            <!-- Col 3: Customer Care & Legal -->
            <div class="space-y-3 flex flex-col items-center md:items-start">
                <h4 class="text-xs uppercase tracking-wider font-extrabold text-slate-900">Customer Care</h4>
                <ul class="space-y-2 text-[11px]">
                    <li><a href="{{ route('page.about') }}" class="text-slate-600 hover:text-slate-950 transition font-medium">About {{ $storeName }}</a></li>
                    <li><a href="{{ route('page.terms') }}" class="text-slate-600 hover:text-slate-950 transition font-medium">Terms and Conditions</a></li>
                    <li><a href="{{ route('page.refund') }}" class="text-slate-900 hover:text-black transition font-bold">Return &amp; Refund Policy</a></li>
                    <li><a href="{{ route('page.privacy') }}" class="text-slate-600 hover:text-slate-950 transition font-medium">Privacy Policy</a></li>
                    <li><a href="{{ route('page.contact') }}" class="text-slate-600 hover:text-slate-950 transition font-medium">Contact &amp; Store Location</a></li>
                    <li><a href="{{ route('checkout.track') }}" class="text-slate-600 hover:text-slate-950 transition font-medium">Track Order Real-Time</a></li>
                </ul>
            </div>

            <!-- Col 4: Business Identity -->
            <div class="space-y-3 flex flex-col items-center md:items-start">
                <h4 class="text-xs uppercase tracking-wider font-extrabold text-slate-900">Business Information</h4>
                <div class="space-y-1.5 text-[11px] text-slate-600 leading-relaxed">
                    <p><span class="text-slate-400">Company:</span> <strong class="text-slate-900 font-bold">{{ $storeName }}</strong></p>
                    <p><span class="text-slate-400">Trade License:</span> <strong class="text-slate-900 font-mono font-bold">{{ $tradeLicense }}</strong></p>
                    <p><span class="text-slate-400">Helpline:</span> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $storePhone) }}" class="text-slate-900 hover:text-slate-700 font-bold">{{ $storePhone }}</a></p>
                    <p class="pt-0.5"><span class="text-slate-400">Address:</span><br><span class="text-slate-800 font-medium">{{ $storeAddress }}</span></p>
                </div>
            </div>
        </div>

        <!-- 3. Payment Methods Bar -->
        <div class="pt-6 border-t border-slate-200">
            <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4 sm:p-5 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 text-[11px]">
                    <span class="inline-flex items-center gap-1.5 text-slate-700 font-bold bg-white border border-slate-200 px-2.5 py-1 rounded-lg">
                        Cash on Delivery (COD) Available
                    </span>
                    <span class="text-slate-500 font-medium hidden lg:inline">&bull; SSL Encrypted Checkout</span>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2">
                    @foreach(['bkash.png' => 'bKash', 'nagad.png' => 'Nagad', 'visa.png' => 'Visa', 'mastercard.png' => 'MasterCard', 'amex.png' => 'Amex'] as $file => $label)
                        <div class="bg-white rounded-xl px-2.5 py-1 flex items-center justify-center border border-slate-200 h-8" title="{{ $label }}">
                            <img src="{{ asset('payment_logo/'.$file) }}" alt="{{ $label }}" class="h-6 w-auto object-contain">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 4. Bottom Line -->
        <div class="border-t border-slate-200 pt-5 flex flex-col md:flex-row items-center justify-between text-[11px] text-slate-500 gap-3 text-center md:text-left">
            <p>&copy; {{ date('Y') }} {{ $storeName }}. Trade License: {{ $tradeLicense }}. All rights reserved.</p>
            <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                <a href="{{ route('page.about') }}" class="hover:text-slate-900 transition">About Us</a>
                <span class="text-slate-300">&bull;</span>
                <a href="{{ route('page.terms') }}" class="hover:text-slate-900 transition">Terms and Conditions</a>
                <span class="text-slate-300">&bull;</span>
                <a href="{{ route('page.refund') }}" class="hover:text-slate-900 transition font-bold">Return &amp; Refund</a>
                <span class="text-slate-300">&bull;</span>
                <a href="{{ route('page.privacy') }}" class="hover:text-slate-900 transition">Privacy Policy</a>
                <span class="text-slate-300">&bull;</span>
                <a href="{{ route('admin.login') }}" class="hover:text-slate-900 transition">Admin CMS</a>
            </div>
        </div>
    </div>
</footer>
