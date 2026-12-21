@extends('front.layouts.app')

@section('title', 'Contact Us & Store Location | Aurixc')

@section('content')
    <x-page-header
        tag="Help & Support"
        title="Contact Aurixc"
        subtitle="Have questions about gadget compatibility, order status, or wholesale queries? Reach out anytime."
        class="py-14 sm:py-16"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
            <!-- Left: Storefront Details & Info -->
            <div class="space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Storefront &amp; Registration</span>
                    <h2 class="font-heading text-2xl text-slate-900 font-extrabold">Aurixc</h2>
                    
                    <div class="space-y-3.5 text-xs text-slate-600 border-t border-slate-100 pt-4">
                        <p><strong class="text-slate-900 block mb-0.5">Registered Store Address:</strong>{{ $storeAddress }}</p>
                        <p><strong class="text-slate-900 block mb-0.5">Trade License Number:</strong><span class="font-mono font-bold text-slate-900 text-sm">{{ $tradeLicense ?? 'TRAD/DNCC/048291/2026' }}</span></p>
                        <p><strong class="text-slate-900 block mb-0.5">Direct Helpline / Orders:</strong><a href="tel:{{ $storePhone }}" class="text-slate-900 font-bold hover:underline text-sm">{{ $storePhone }}</a></p>
                        <p><strong class="text-slate-900 block mb-0.5">WhatsApp Support:</strong><a href="https://wa.me/88+880 1700-000000" target="_blank" class="text-emerald-600 font-bold hover:underline text-sm">+880 1700-000000 (Instant Chat)</a></p>
                        <p><strong class="text-slate-900 block mb-0.5">Customer Support Email:</strong><a href="mailto:{{ $storeEmail }}" class="text-slate-700 hover:text-slate-900">{{ $storeEmail }}</a></p>
                        <p><strong class="text-slate-900 block mb-0.5">Opening Hours:</strong>Saturday &ndash; Thursday: 9:00 AM &ndash; 10:00 PM (Friday: 2:00 PM &ndash; 10:00 PM)</p>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-3">
                    <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Fulfillment Timelines</span>
                    <h3 class="font-heading text-lg text-slate-900 font-bold">Delivery &amp; Warranty</h3>
                    <div class="text-xs text-slate-600 space-y-2">
                        <p>• <strong>Natore &amp; Rajshahi Delivery:</strong> Express delivery within <strong>1 to 2 days</strong>.</p>
                        <p>• <strong>Nationwide Delivery:</strong> Reliable courier delivery within <strong>2 to 4 days</strong>.</p>
                        <p>• <strong>7-Day Replacement:</strong> Instant replacement for technical issues within 7 days.</p>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200 shadow-sm space-y-6">
                <h3 class="font-heading text-xl sm:text-2xl text-slate-900 font-extrabold">Send Us A Message</h3>
                <form action="{{ route('page.contact.submit') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Your Full Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="Md. Hasan"
                               class="w-full p-3 bg-slate-50 text-slate-900 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" required placeholder="yourname@gmail.com"
                               class="w-full p-3 bg-slate-50 text-slate-900 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:bg-white focus:outline-none transition">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Subject <span class="text-rose-500">*</span></label>
                        <input type="text" name="subject" required placeholder="Product inquiry / Order tracking / Warranty claim"
                               class="w-full p-3 bg-slate-50 text-slate-900 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:bg-white focus:outline-none transition">
                    </div>

                    <div class="space-y-1">
                        <label class="block font-bold text-slate-700">Message / Request Details <span class="text-rose-500">*</span></label>
                        <textarea name="message" required rows="4" placeholder="Tell us about the gadget model or how we can assist you..."
                                  class="w-full p-3 bg-slate-50 text-slate-900 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:bg-white focus:outline-none transition"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider py-4 rounded-xl shadow-md transition duration-200">
                        Submit Message &rarr;
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
