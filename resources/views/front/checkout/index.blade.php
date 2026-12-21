@extends('front.layouts.app')

@section('title', 'Secure Checkout | Aurixc')

@section('content')
<x-page-header
    tag="Instant Checkout"
    title="Secure Order Checkout"
    subtitle="Complete your shipping information and choose your payment method" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left 2 Cols: Shipping & Payment Method Selection -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Client Information -->
                <x-card class="p-5 sm:p-8 space-y-5">
                    <div class="flex items-center space-x-3 border-b border-slate-100 pb-3">
                        <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">1</span>
                        <h2 class="font-heading text-base sm:text-lg text-slate-900 font-bold">Customer Details</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <x-input
                            label="Full Name"
                            name="customer_name"
                            :value="old('customer_name')"
                            placeholder="Your full name"
                            :required="true" />

                        <x-input
                            label="Email Address"
                            name="customer_email"
                            type="email"
                            :value="old('customer_email')"
                            placeholder="name@example.com"
                            :required="true" />

                        <div class="sm:col-span-2">
                            <x-input
                                label="Mobile Phone Number (For Courier & Payment SMS)"
                                name="customer_phone"
                                :value="old('customer_phone')"
                                placeholder="01XXXXXXXXX"
                                :required="true" />
                        </div>
                    </div>
                </x-card>

                <!-- Shipping Address -->
                <x-card class="p-5 sm:p-8 space-y-5">
                    <div class="flex items-center space-x-3 border-b border-slate-100 pb-3">
                        <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">2</span>
                        <h2 class="font-heading text-base sm:text-lg text-slate-900 font-bold">Delivery Destination</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="space-y-1.5 sm:col-span-2">
                            <label class="block font-semibold text-slate-700">Full Delivery Address <span class="text-rose-600">*</span></label>
                            <textarea name="shipping_address" required rows="2" placeholder="House/Holding no, Road, Area, Thana / Upazila"
                                class="w-full text-xs p-2.5 border border-slate-200 bg-slate-50 focus:bg-white rounded-xl focus:ring-2 focus:ring-slate-900 focus:border-slate-900 focus:outline-none transition shadow-sm text-slate-900">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>

                        <x-input
                            label="City / District"
                            name="shipping_city"
                            :value="old('shipping_city')"
                            placeholder="City / District (e.g. Dhaka, Chittagong, Natore)"
                            :required="true" />

                        <x-input
                            label="Postal Code (Optional)"
                            name="shipping_postal_code"
                            :value="old('shipping_postal_code')"
                            placeholder="Postal code (optional)" />

                        <div class="sm:col-span-2">
                            <x-input
                                label="Order Notes / Delivery Instructions"
                                name="order_notes"
                                :value="old('order_notes')"
                                placeholder="E.g. Call before delivery, deliver in afternoon, etc." />
                        </div>
                    </div>
                </x-card>

                <!-- Payment Method: shurjoPay & COD -->
                <x-card class="p-5 sm:p-8 space-y-5">
                    <div class="flex items-center space-x-3 border-b border-slate-100 pb-3">
                        <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center">3</span>
                        <h2 class="font-heading text-base sm:text-lg text-slate-900 font-bold">Payment Selection</h2>
                    </div>

                    <div class="space-y-3">
                        <!-- Option 1: shurjoPay Gateway -->
                        <label class="relative flex items-start p-4 sm:p-5 border-2 rounded-xl cursor-pointer transition hover:border-slate-400 group has-[:checked]:border-slate-900 has-[:checked]:bg-slate-50 bg-white">
                            <input type="radio" name="payment_method" value="shurjopay" checked class="mt-1 text-slate-900 focus:ring-slate-900">
                            <div class="ml-3 sm:ml-4 space-y-2 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ asset('payment_logo/shurjopay.png') }}" alt="shurjoPay" class="h-6 sm:h-7 w-auto object-contain">
                                        <span class="font-bold text-xs uppercase tracking-wider text-slate-900">
                                            Online Payment (shurjoPay)
                                        </span>
                                    </div>

                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed font-normal">
                                    Pay securely via <strong class="text-slate-800">bKash, Nagad, Rocket, Upay, Cards, or Internet Banking</strong> through shurjoPay.
                                </p>

                                <!-- All Payment Channel Logos -->
                                <div class="pt-2 border-t border-slate-100/80">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block mb-2">Supported Payment Channels:</span>
                                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                        <!-- MFS -->
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="bKash">
                                            <img src="{{ asset('payment_logo/bkash.png') }}" alt="bKash" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Nagad">
                                            <img src="{{ asset('payment_logo/nagad.png') }}" alt="Nagad" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Rocket">
                                            <img src="{{ asset('payment_logo/rocket.png') }}" alt="Rocket" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Upay">
                                            <img src="{{ asset('payment_logo/upay.png') }}" alt="Upay" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="CellFin">
                                            <img src="{{ asset('payment_logo/CellFin.png') }}" alt="CellFin" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Tap">
                                            <img src="{{ asset('payment_logo/Tap.png') }}" alt="Tap" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Pathao Pay">
                                            <img src="{{ asset('payment_logo/Pathao_Pay.png') }}" alt="Pathao Pay" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Pocket">
                                            <img src="{{ asset('payment_logo/Pocket.png') }}" alt="Pocket" class="max-h-5 max-w-full object-contain">
                                        </div>

                                        <!-- Cards -->
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Visa">
                                            <img src="{{ asset('payment_logo/visa.png') }}" alt="Visa" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="MasterCard">
                                            <img src="{{ asset('payment_logo/mastercard.png') }}" alt="MasterCard" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="American Express">
                                            <img src="{{ asset('payment_logo/amex.png') }}" alt="AMEX" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="NexusPay">
                                            <img src="{{ asset('payment_logo/nexus_pay.png') }}" alt="NexusPay" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="UnionPay">
                                            <img src="{{ asset('payment_logo/Union_Pay.png') }}" alt="UnionPay" class="max-h-5 max-w-full object-contain">
                                        </div>

                                        <!-- Bank Wallets -->
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="OK Wallet">
                                            <img src="{{ asset('payment_logo/Ok_Wallet.png') }}" alt="OK Wallet" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Islamic Wallet">
                                            <img src="{{ asset('payment_logo/Islamic_Wallet.png') }}" alt="Islamic Wallet" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="mCash">
                                            <img src="{{ asset('payment_logo/M_Cash.png') }}" alt="mCash" class="max-h-5 max-w-full object-contain">
                                        </div>
                                        <div class="bg-white rounded-lg px-2 py-1 flex items-center justify-center border border-slate-200/90 shadow-2xs hover:border-slate-300 transition h-8 min-w-[50px] max-w-[62px]" title="Meghna Pay">
                                            <img src="{{ asset('payment_logo/Meghna.png') }}" alt="Meghna Pay" class="max-h-5 max-w-full object-contain">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Option 2: Cash on Delivery -->
                        <label class="relative flex items-start p-4 sm:p-5 border-2 rounded-xl cursor-pointer transition hover:border-slate-400 group has-[:checked]:border-slate-900 has-[:checked]:bg-slate-50 bg-white">
                            <input type="radio" name="payment_method" value="cod" class="mt-1 text-slate-900 focus:ring-slate-900">
                            <div class="ml-3 sm:ml-4 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-xs uppercase tracking-wider text-slate-900">
                                        Cash on Delivery (COD)
                                    </span>
                                    <span class="text-[10px] text-slate-500 font-medium">Nationwide</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed font-normal">
                                    Check your package upon delivery and pay physical cash to the courier agent.
                                </p>
                            </div>
                        </label>
                    </div>
                </x-card>
            </div>

            <!-- Right Col: Order Items Review & Final CTA -->
            <div class="space-y-4">
                <x-card class="sticky top-28 space-y-4">
                    <h3 class="font-heading text-base text-slate-900 font-bold border-b border-slate-100 pb-3">Order Summary</h3>

                    <!-- Ensembles list -->
                    <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto pr-1">
                        @foreach($cart as $item)
                        <div class="py-2.5 flex items-center justify-between text-xs space-x-3">
                            <div class="flex items-center space-x-2.5">
                                <img src="{{ $item['image'] }}" alt="" class="w-10 h-10 object-contain rounded-lg bg-slate-50 border border-slate-200 p-0.5 shrink-0">
                                <div>
                                    <p class="font-bold text-xs text-slate-900 truncate max-w-[140px] sm:max-w-[180px]">{{ $item['name'] }}</p>
                                    <p class="text-[11px] text-slate-500">Qty: {{ $item['quantity'] }} @if(!empty($item['size'])) &bull; {{ $item['size'] }} @endif</p>
                                </div>
                            </div>
                            <span class="font-bold text-slate-900 shrink-0">৳{{ number_format($item['price'] * $item['quantity']) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Calculations -->
                    <div class="border-t border-slate-100 pt-3 space-y-2 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="text-slate-900 font-bold">৳{{ number_format($subtotal) }}</span>
                        </div>

                        @if($discount > 0)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>Voucher Discount</span>
                            <span>-৳{{ number_format($discount) }}</span>
                        </div>
                        @endif

                        <div class="flex justify-between">
                            <span>Shipping Fee</span>
                            <span>
                                @if($shippingFee == 0)
                                <span class="text-emerald-600 font-bold">FREE Delivery</span>
                                @else
                                <span class="text-slate-900 font-bold">৳{{ number_format($shippingFee) }}</span>
                                @endif
                            </span>
                        </div>

                        <div class="border-t border-slate-100 pt-2 flex justify-between items-baseline font-bold text-base text-slate-900">
                            <span>Total Due</span>
                            <span class="text-slate-900 text-xl font-extrabold">৳{{ number_format($total) }}</span>
                        </div>
                    </div>

                    <!-- Mandatory Blank Checkbox with Hyperlinks -->
                    <div class="pt-3 border-t border-slate-100">
                        <label class="flex items-start space-x-2.5 cursor-pointer text-left select-none group">
                            <input type="checkbox" name="terms_agreement" value="1" required
                                class="mt-0.5 w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900 transition cursor-pointer">
                            <span class="text-[11px] text-slate-600 leading-relaxed font-normal">
                                I have read and agree to the
                                <a href="{{ route('page.terms') }}" target="_blank" class="text-slate-900 font-bold underline hover:text-black">Terms &amp; Conditions</a>,
                                <a href="{{ route('page.privacy') }}" target="_blank" class="text-slate-900 font-bold underline hover:text-black">Privacy Policy</a>, and
                                <a href="{{ route('page.refund') }}" target="_blank" class="text-slate-900 font-bold underline hover:text-black">Return &amp; Refund Policy</a>.
                                <span class="text-rose-600 font-bold">*</span>
                            </span>
                        </label>
                        @error('terms_agreement')
                        <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 font-black text-xs uppercase tracking-wider py-4 rounded-xl shadow-md hover:shadow-lg transition duration-200">
                            Complete Order &amp; Pay &rarr;
                        </button>
                    </div>

                    <div class="text-[10px] text-center text-slate-500 space-y-1">
                        <p>🔒 256-bit SSL Security &bull; shurjoPay Gateway</p>
                        <p>All 64 districts in Bangladesh &bull; Express Dispatch</p>
                    </div>
                </x-card>
            </div>
        </div>
    </form>
</div>
@endsection