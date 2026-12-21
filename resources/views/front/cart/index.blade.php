@extends('front.layouts.app')

@section('title', 'Your Shopping Cart | Aurixc')

@section('content')
    <x-page-header
        tag="Review Items"
        title="Shopping Cart"
        subtitle="Review your selected gadgets before proceeding to secure checkout"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        @if(empty($cart))
            <x-card class="p-10 sm:p-16 text-center max-w-xl mx-auto space-y-5">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-700 border border-slate-200 flex items-center justify-center mx-auto shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h2 class="font-heading text-xl sm:text-2xl text-slate-900 font-bold">Your shopping cart is empty</h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-sm mx-auto">
                    Explore our collection of authentic wireless TWS earbuds, fast chargers, smartwatches and tech accessories.
                </p>
                <div class="pt-2">
                    <a href="{{ route('shop.index') }}" class="inline-block bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition shadow-sm">
                        Explore Gadget Catalog
                    </a>
                </div>
            </x-card>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Cart Items List -->
                <div class="lg:col-span-2 space-y-4">
                    <form action="{{ route('cart.update') }}" method="POST" id="cartForm">
                        @csrf
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-100 overflow-hidden">
                            @foreach($cart as $key => $item)
                                <div class="p-4 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                    <div class="flex items-center space-x-3 sm:space-x-4">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 sm:w-20 sm:h-20 object-contain rounded-xl border border-slate-200 bg-slate-50 p-1 shrink-0">
                                        <div class="space-y-1">
                                            <h3 class="font-heading text-sm sm:text-base text-slate-900 font-bold">
                                                <a href="{{ route('shop.show', $item['slug']) }}" class="hover:text-slate-600 transition">{{ $item['name'] }}</a>
                                            </h3>
                                            <div class="text-xs text-slate-500 space-x-2 sm:space-x-3">
                                                @if(!empty($item['size']))
                                                    <span>Variant: <strong class="text-slate-700">{{ $item['size'] }}</strong></span>
                                                @endif
                                                @if(!empty($item['color']))
                                                    <span>Color: <strong class="text-slate-700">{{ $item['color'] }}</strong></span>
                                                @endif
                                            </div>
                                            <p class="text-xs font-bold text-slate-900">
                                                ৳{{ number_format($item['price']) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between w-full sm:w-auto sm:space-x-5 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                        <div class="flex items-center space-x-2">
                                            <label class="text-xs text-slate-500 font-medium">Qty:</label>
                                            <input type="number" name="quantities[{{ $key }}]" value="{{ $item['quantity'] }}" min="1" max="50"
                                                   class="w-16 text-center border border-slate-200 bg-slate-50 rounded-xl py-1 text-xs text-slate-900 font-bold focus:ring-2 focus:ring-slate-900 focus:outline-none">
                                        </div>

                                        <p class="font-extrabold text-slate-900 text-sm sm:text-base">
                                            ৳{{ number_format($item['price'] * $item['quantity']) }}
                                        </p>

                                        <button type="submit" form="delete-{{ $key }}" class="text-slate-400 hover:text-rose-600 transition p-1" title="Remove Item">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 flex flex-col sm:flex-row justify-between items-center gap-3">
                            <a href="{{ route('shop.index') }}" class="text-xs text-slate-700 hover:text-slate-900 font-semibold flex items-center gap-1">
                                &larr; Continue Shopping
                            </a>
                            <button type="submit" class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold px-4 py-2.5 rounded-xl border border-slate-200 transition">
                                Update Shopping Bag
                            </button>
                        </div>
                    </form>

                    <!-- Hidden Delete Forms -->
                    @foreach($cart as $key => $item)
                        <form id="delete-{{ $key }}" action="{{ route('cart.remove', $key) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                </div>

                <!-- Right: Order Summary & Coupon -->
                <div class="space-y-4">
                    <!-- Coupon Voucher Form -->
                    <x-card class="space-y-3">
                        <h3 class="font-heading text-sm text-slate-900 font-bold">Discount Voucher</h3>
                        @if($coupon)
                            <div class="flex items-center justify-between bg-slate-100 border border-slate-200 p-3 rounded-xl text-xs text-slate-900">
                                <div>
                                    <p class="font-bold font-mono">Code: {{ $coupon->code }}</p>
                                    <p class="text-[11px] text-slate-600">Applied ({{ $coupon->type === 'percent' ? $coupon->value . '% off' : '৳' . $coupon->value . ' off' }})</p>
                                </div>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 hover:underline font-bold">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex space-x-2">
                                @csrf
                                <input type="text" name="code" placeholder="E.g. WELCOME10" required
                                       class="flex-1 text-xs uppercase p-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-slate-900 focus:outline-none bg-slate-50 font-bold">
                                <button type="submit" class="bg-slate-900 hover:bg-black text-white text-xs font-bold px-4 rounded-xl transition">
                                    Apply
                                </button>
                            </form>
                            <p class="text-[11px] text-slate-500">Try voucher code <span class="font-mono font-bold text-slate-900">WELCOME10</span> for 10% off.</p>
                        @endif
                    </x-card>

                    <!-- Financial Summary Box -->
                    <x-card class="space-y-4">
                        <h3 class="font-heading text-base text-slate-900 font-bold border-b border-slate-100 pb-3">Order Summary</h3>
                        
                        <div class="space-y-2.5 text-xs text-slate-600">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="text-slate-900 font-bold">৳{{ number_format($subtotal) }}</span>
                            </div>
                            
                            @if($discount > 0)
                                <div class="flex justify-between text-emerald-600 font-semibold">
                                    <span>Discount</span>
                                    <span>-৳{{ number_format($discount) }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between">
                                <span>Delivery Fee</span>
                                <span>
                                    @if($shippingFee == 0)
                                        <span class="text-emerald-600 font-bold">FREE Delivery</span>
                                    @else
                                        <span class="text-slate-900 font-bold">৳{{ number_format($shippingFee) }}</span>
                                    @endif
                                </span>
                            </div>

                            @if($subtotal < $freeShippingThreshold)
                                <p class="text-[11px] text-slate-700 bg-slate-50 border border-slate-200 p-2 rounded-lg">
                                    Add ৳{{ number_format($freeShippingThreshold - $subtotal) }} more to unlock <strong>FREE Delivery</strong> across Bangladesh.
                                </p>
                            @endif
                        </div>

                        <div class="border-t border-slate-100 pt-3 flex justify-between items-baseline">
                            <span class="font-heading text-sm text-slate-900 font-bold">Grand Total</span>
                            <span class="font-extrabold text-2xl text-slate-900">৳{{ number_format($total) }}</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('checkout.index') }}" class="w-full block text-center bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 font-black text-xs uppercase tracking-wider py-4 rounded-xl shadow-md hover:shadow-lg transition duration-200">
                                Proceed to Checkout &rarr;
                            </a>
                        </div>

                        <p class="text-[11px] text-center text-slate-500">
                            🔒 100% Encrypted Checkout via shurjoPay Gateway
                        </p>
                    </x-card>
                </div>
            </div>
        @endif
    </div>
@endsection
