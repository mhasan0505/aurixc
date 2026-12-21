@extends('front.layouts.app')

@section('title', 'Privacy Policy | Aurixc')

@section('content')
    <x-page-header
        tag="Data Privacy"
        title="Privacy & Data Protection Policy"
        subtitle="Our commitment to safeguarding your personal data, transaction confidentiality, and customer privacy."
        class="py-14 sm:py-16"
    />

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16 space-y-10 text-xs sm:text-sm text-slate-600 font-normal leading-relaxed">
        
        <!-- Corporate Identity Header -->
        <div class="p-6 bg-white rounded-2xl border border-slate-200 space-y-3 shadow-sm">
            <h2 class="font-heading text-lg text-slate-900 font-bold">Data Controller &amp; Business Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 text-xs">
                <p><strong class="text-slate-900 block">Legal Entity:</strong> Aurixc</p>
                <p><strong class="text-slate-900 block">Trade License No:</strong> <span class="font-mono font-bold text-slate-900 text-sm">{{ $tradeLicense ?? 'TRAD/DNCC/048291/2026' }}</span></p>
                <p><strong class="text-slate-900 block">Helpline / Contact:</strong> <a href="tel:{{ $storePhone ?? '+880 1700-000000' }}" class="text-slate-900 font-bold hover:underline">{{ $storePhone ?? '+880 1700-000000' }}</a></p>
                <p><strong class="text-slate-900 block">Registered Address:</strong> {{ $storeAddress ?? 'Kazipur Diyar ( Trimohoni Bazar) Boiddo Belgoriya, Noldanga, Nator.' }}</p>
            </div>
        </div>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">1. Overview &amp; Commitment</h3>
            <p>
                At Aurixc, we value your privacy. This Privacy Policy details the types of information we collect, how it is used for fulfillment, and how we protect your personal information when you shop with us.
            </p>
        </section>

        <section class="space-y-3 p-5 bg-slate-50 border border-slate-200 rounded-2xl">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">2. Third-Party Advertisements &amp; Data Responsibility</h3>
            <p>
                <strong>No Third-Party Advertisements:</strong> Aurixc does not host or display third-party advertisements or ad tracking networks on this website.
            </p>
            <p class="pt-1">
                <strong>Customer Information Confidentiality:</strong> We do not sell, trade, or share your contact or order information with unauthorized commercial third parties. Customer shipping details (name, delivery address, and phone number) are only shared with licensed courier services solely for delivery dispatch.
            </p>
        </section>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">3. Information We Collect</h3>
            <ul class="list-disc pl-5 space-y-1.5 text-slate-600">
                <li><strong>Contact Details:</strong> Full name, shipping address, mobile phone number, and email.</li>
                <li><strong>Order History:</strong> Purchased gadget models, item quantities, invoice values, and parcel tracking references.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h3 class="font-heading text-base sm:text-lg text-slate-900 font-bold">4. Payment Gateway Security</h3>
            <p>
                All digital transactions are processed securely via the shurjoPay payment gateway with 256-bit SSL encryption. Aurixc does <strong>not</strong> store or capture customer card numbers, CVVs, or OTP credentials on local servers.
            </p>
        </section>
    </div>
@endsection
