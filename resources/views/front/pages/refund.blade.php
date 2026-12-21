@extends('front.layouts.app')

@section('title', 'Warranty & Replacement Policy | Aurixc')

@section('content')
    <x-page-header
        tag="Customer Protection"
        title="Warranty & Replacement Policy"
        subtitle="Transparent, straightforward, and customer-first warranty and replacement procedures for all electronic gadgets."
        class="py-14 sm:py-16"
    />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 space-y-10">
        
        <!-- Highlight Box -->
        <div class="p-6 sm:p-8 rounded-3xl bg-slate-900 border border-slate-800 text-white shadow-sm space-y-3">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 text-white border border-white/20 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h2 class="font-heading text-xl sm:text-2xl text-white font-extrabold">7-Day Hassle-Free Replacement Guarantee</h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                If your gadget arrives with any factory defect, charging malfunction, or technical failure, <strong>Aurixc</strong> will replace it with a brand new unit within <strong class="text-emerald-400">7 days of delivery</strong>. If a replacement unit is out of stock, a full refund will be disbursed within <strong>7 working days</strong> to your original payment method or MFS account.
            </p>
        </div>

        <div class="space-y-8 text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
            
            <!-- Section 1 -->
            <section class="space-y-3 border-b border-slate-100 pb-6">
                <h3 class="font-heading text-lg text-slate-900 font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-900"></span>
                    <span>1. Coverage &amp; Eligibility Criteria</span>
                </h3>
                <p>
                    All items purchased from Aurixc (online storefront or physical shop in Trimohoni Bazar, Noldanga, Natore) are eligible for warranty coverage under the following terms:
                </p>
                <ul class="list-disc pl-5 space-y-1.5 text-slate-600">
                    <li>The product displays manufacturing or technical defects (e.g. TWS earbud not pairing, charger not outputting power, power bank digital screen not turning on).</li>
                    <li>The item must be reported within <strong>7 calendar days</strong> from delivery date.</li>
                    <li>Original packaging, box, cables, and warranty stickers must be returned intact.</li>
                    <li>Physical damage, water damage on non-waterproof items, burn marks, or tampering void the warranty.</li>
                </ul>
            </section>

            <!-- Section 2 -->
            <section class="space-y-3 border-b border-slate-100 pb-6">
                <h3 class="font-heading text-lg text-slate-900 font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-900"></span>
                    <span>2. Brand Warranty Coverage (3 to 12 Months)</span>
                </h3>
                <p>
                    Selected chargers, power banks, and high-end audio devices come with extended official brand replacement warranties (specified on individual product cards). Aurixc assists customers throughout the entire warranty claim period.
                </p>
            </section>

            <!-- Section 3 -->
            <section class="space-y-3 border-b border-slate-100 pb-6">
                <h3 class="font-heading text-lg text-slate-900 font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-900"></span>
                    <span>3. Refund Settlement Timeline (7 Working Days)</span>
                </h3>
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-2 text-slate-600">
                    <p>• <strong>Technical Inspection:</strong> 24 to 48 hours following receipt of the returned item at our Natore store.</p>
                    <p>• <strong>Replacement Dispatch:</strong> Shipped immediately upon defect confirmation.</p>
                    <p>• <strong>Refund Disbursement:</strong> Settled within <strong>7 working days</strong> via bKash, Nagad, Card, or shurjoPay.</p>
                </div>
            </section>

            <!-- Section 4 -->
            <section class="space-y-3">
                <h3 class="font-heading text-lg text-slate-900 font-bold flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-900"></span>
                    <span>4. How to Initiate a Claim</span>
                </h3>
                <p>
                    To request an exchange or claim warranty, contact our official support hotline at <a href="tel:{{ $storePhone ?? '+880 1700-000000' }}" class="text-slate-900 font-bold hover:underline">{{ $storePhone ?? '+880 1700-000000' }}</a> or message us on WhatsApp with your Order ID and a brief video showing the defect.
                </p>
            </section>
        </div>
    </div>
@endsection
