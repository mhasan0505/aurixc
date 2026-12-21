@extends('front.layouts.app')

@section('title', 'About Us | Company Profile & Credentials | Aurixc')

@section('content')
    <x-page-header
        tag="Company Profile"
        title="About Aurixc"
        subtitle="Empowering your digital lifestyle with 100% genuine mobile gadgets, high-speed charging, and audio gear."
        class="py-14 sm:py-16"
    />

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 space-y-12">
        
        <!-- Official Business Credentials Card -->
        <div class="bg-white text-slate-800 rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm space-y-6">
            <div class="flex items-center space-x-3.5 border-b border-slate-100 pb-5">
                <div class="w-12 h-12 rounded-2xl bg-slate-900 flex items-center justify-center text-white shrink-0 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Official Business Profile</span>
                    <h2 class="font-heading text-xl sm:text-2xl text-slate-900 font-extrabold">Corporate Identity &amp; Trade Credentials</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 text-xs text-slate-600">
                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Business Legal Name</span>
                    <p class="font-bold text-slate-900 text-sm">Aurixc</p>
                    <p class="text-[11px] text-slate-500">Registered Commercial Enterprise in Bangladesh</p>
                </div>

                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Trade License Number</span>
                    <p class="font-mono font-bold text-slate-900 text-sm tracking-wider">{{ $tradeLicense ?? 'TRAD/DNCC/048291/2026' }}</p>
                    <p class="text-[11px] text-slate-500">Official Municipal Registration</p>
                </div>

                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Customer Helpline &amp; Orders</span>
                    <p class="font-bold text-slate-900 text-sm"><a href="tel:{{ $storePhone ?? '+880 1700-000000' }}" class="text-slate-900 hover:underline">{{ $storePhone ?? '+880 1700-000000' }}</a></p>
                    <p class="text-[11px] text-slate-500">Available Saturday &ndash; Thursday: 9:00 AM &ndash; 10:00 PM</p>
                </div>

                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Registered Business Address</span>
                    <p class="font-medium text-slate-900 text-xs leading-relaxed">{{ $storeAddress ?? 'Kazipur Diyar ( Trimohoni Bazar) Boiddo Belgoriya, Noldanga, Nator.' }}</p>
                    <p class="text-[11px] text-slate-500">Noldanga, Natore, Bangladesh</p>
                </div>

                <div class="space-y-1.5 p-4 rounded-2xl bg-slate-50 border border-slate-200 sm:col-span-2">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Business Activity &amp; Scope</span>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Retail, wholesale distribution, and nationwide supply of genuine electronic gadgets, wireless Bluetooth audio, true wireless stereo (TWS) earbuds, fast GaN power adapters, high-capacity power banks, mobile gaming gear, smartphone accessories, and quality stationary supplies.
                    </p>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                <div class="flex items-center space-x-2">
                    <span>🚚</span>
                    <span><strong>Nationwide Shipping:</strong> Natore: 1-2 Days | All Districts: 2-4 Days</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span>🛡️</span>
                    <span><strong>Warranty:</strong> 7-Day Replacement Guarantee</span>
                </div>
            </div>
        </div>

        <!-- Story & Values Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Our Journey</span>
                <h2 class="font-heading text-2xl sm:text-3xl text-slate-900 font-extrabold">Authentic Gadgets Sourced With Precision</h2>
                <p>
                    Established at Trimohoni Bazar, Noldanga, Natore, <strong>Aurixc</strong> was founded on a simple premise: delivering 100% genuine, reliable mobile tech, accessories, and stationary supplies directly to customers across Bangladesh at reasonable prices.
                </p>
                <p>
                    In an accessory market flooded with fragile replicas, Aurixc rigorously quality-tests every unit—from GaN heat dissipation to audio battery life—ensuring our customers receive dependable performance every single time.
                </p>
            </div>
            <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-sm bg-slate-50 border border-slate-200 p-4 flex items-center justify-center">
                <img src="{{ asset('product/Audio & Earphones/Bluetooth Speakers/Bluetooth_Speakers (1).jpg') }}" alt="Aurixc Gear" class="w-full h-full object-contain">
            </div>
        </div>

        <!-- Call to Action -->
        <div class="bg-slate-50 p-8 sm:p-10 rounded-3xl border border-slate-200 text-center space-y-4">
            <h3 class="font-heading text-xl sm:text-2xl text-slate-900 font-bold">Have Inquiries or Need Bulk Orders?</h3>
            <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto leading-relaxed">
                Contact our support team directly or visit our physical storefront at Trimohoni Bazar, Noldanga, Natore.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <a href="{{ route('page.contact') }}" class="bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition shadow-sm">
                    Contact Us
                </a>
                <a href="{{ route('shop.index') }}" class="border border-slate-200 bg-white hover:bg-slate-100 text-slate-800 font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition shadow-sm">
                    Browse All Gadgets
                </a>
            </div>
        </div>
    </div>
@endsection
