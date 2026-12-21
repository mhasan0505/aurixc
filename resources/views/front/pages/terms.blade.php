@extends('front.layouts.app')

@section('title', 'Terms & Conditions | Aurixc')

@section('content')
    <x-page-header
        tag="Legal & Compliance"
        title="Terms & Conditions"
        subtitle="Terms governing the ordering, purchase, and warranty of products from Aurixc."
        class="py-14 sm:py-16"
    />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 space-y-10 text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
        
        <!-- Corporate Identity Banner -->
        <div class="p-6 bg-white rounded-2xl border border-slate-200 space-y-3 shadow-sm">
            <h2 class="font-heading text-lg text-slate-900 font-bold">Business &amp; Trade License Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 text-xs">
                <p><strong class="text-slate-900 block">Legal Entity:</strong> Aurixc</p>
                <p><strong class="text-slate-900 block">Trade License No:</strong> <span class="font-mono font-bold text-slate-900 text-sm">{{ $tradeLicense ?? 'TRAD/DNCC/048291/2026' }}</span></p>
                <p><strong class="text-slate-900 block">Helpline / WhatsApp:</strong> <a href="tel:{{ $storePhone ?? '+880 1700-000000' }}" class="text-slate-900 font-bold hover:underline">{{ $storePhone ?? '+880 1700-000000' }}</a></p>
                <p><strong class="text-slate-900 block">Registered Address:</strong> {{ $storeAddress ?? 'Kazipur Diyar ( Trimohoni Bazar) Boiddo Belgoriya, Noldanga, Nator.' }}</p>
            </div>
        </div>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">1. Agreement to Terms</h3>
            <p>
                Welcome to Aurixc. By accessing our platform, browsing products, placing an online order, or purchasing through our storefront at Trimohoni Bazar, Noldanga, Natore, you agree to be bound by these Terms and Conditions, our <a href="{{ route('page.privacy') }}" class="text-slate-900 font-semibold underline hover:text-black">Privacy Policy</a>, and our <a href="{{ route('page.refund') }}" class="text-slate-900 font-semibold underline hover:text-black">Warranty &amp; Replacement Policy</a>.
            </p>
        </section>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">2. Product Authenticity &amp; Pricing</h3>
            <p>
                All gadgets, accessories, audio hardware, chargers, and stationary sold on Aurixc are 100% genuine and pass quality checks before dispatch. Prices are displayed in Bangladeshi Taka (BDT ৳) inclusive of applicable taxes. Confirmed orders will always be fulfilled at the checkout price.
            </p>
        </section>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">3. Delivery Timelines</h3>
            <p>
                We provide prompt delivery across all 64 districts in Bangladesh:
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="font-bold text-slate-900 text-xs uppercase tracking-wider">Natore &amp; Rajshahi Region</p>
                    <p class="text-slate-900 font-heading text-base pt-1 font-bold">Delivery within 1 to 2 Days</p>
                    <p class="text-[11px] text-slate-500 pt-0.5">Handled via local express delivery or in-store pickup.</p>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <p class="font-bold text-slate-900 text-xs uppercase tracking-wider">Nationwide (All Other Districts)</p>
                    <p class="text-slate-900 font-heading text-base pt-1 font-bold">Delivery within 2 to 4 Days</p>
                    <p class="text-[11px] text-slate-500 pt-0.5">Reliable dispatch via top courier networks (Steadfast, Pathao, REDX).</p>
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">4. Payment &amp; Gateway Security</h3>
            <p>
                We accept Cash on Delivery (COD) as well as secure prepaid payments through the shurjoPay payment gateway, supporting bKash, Nagad, Rocket, Upay, Visa, and MasterCard with 256-bit SSL encryption.
            </p>
        </section>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">5. Warranty &amp; Replacements</h3>
            <p>
                Technical issues and factory defects are covered by our <a href="{{ route('page.refund') }}" class="text-slate-900 font-semibold underline hover:text-black">7-Day Replacement Policy</a>. In the event an exact replacement is unavailable, refunds are disbursed within 7 working days.
            </p>
        </section>
    </div>
@endsection
