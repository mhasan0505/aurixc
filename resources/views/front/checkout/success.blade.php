@extends('front.layouts.app')

@section('title', 'Order Confirmation #' . $order->order_number . ' | Aurixc')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <x-card class="p-6 sm:p-12 space-y-8 shadow-sm">
            <!-- Header Icon & Title -->
            <div class="text-center space-y-3">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto border border-emerald-200 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span class="text-xs uppercase tracking-wider text-slate-500 font-bold block">Order Confirmed</span>
                <h1 class="font-heading text-2xl sm:text-4xl text-slate-900 font-extrabold">Thank You, {{ $order->customer_name }}</h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                    Your order has been registered with Aurixc. A confirmation SMS and email have been dispatched to <strong class="text-slate-800">{{ $order->customer_email }}</strong>.
                </p>
            </div>

            <!-- Metadata Box -->
            <div class="bg-slate-50 rounded-2xl p-5 sm:p-6 border border-slate-200 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Order Number</span>
                    <span class="font-bold text-slate-900 font-mono text-sm">{{ $order->order_number }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Order Date</span>
                    <span class="font-semibold text-slate-800">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold mb-1">Payment Status</span>
                    <x-order-status-badge type="payment" :status="$order->payment_status" />
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Grand Total</span>
                    <span class="font-extrabold text-slate-900 text-sm">৳{{ number_format($order->total_amount ?: $order->grand_total) }}</span>
                </div>
            </div>

            <!-- shurjoPay Transaction Details if Paid -->
            @if($order->isPaid() && $order->transaction_id)
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('payment_logo/shurjopay.png') }}" alt="shurjoPay" class="h-5 w-auto object-contain">
                        <span class="font-bold">Transaction Verified:</span>
                        <span class="font-mono font-semibold">{{ $order->transaction_id }}</span>
                        @if($order->bank_trx_id && $order->bank_trx_id !== $order->transaction_id)
                            <span class="text-[11px] text-emerald-700">(Bank Trx: <span class="font-mono">{{ $order->bank_trx_id }}</span>)</span>
                        @endif
                    </div>
                    <span class="text-[10px] bg-emerald-200 text-emerald-900 font-bold px-2 py-0.5 rounded-md">CLEARED VIA SHURJOPAY</span>
                </div>
            @endif

            <!-- Ensembles Ordered Table -->
            <div class="space-y-3">
                <h3 class="font-heading text-base text-slate-900 font-bold">Gadgets In This Order</h3>
                <div class="border border-slate-200 rounded-2xl divide-y divide-slate-100 overflow-hidden bg-white">
                    @foreach($order->items as $item)
                        <div class="p-4 flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-3">
                                @if($item->product_image)
                                    <img src="{{ $item->product_image }}" alt="" class="w-12 h-12 object-contain rounded-xl bg-slate-50 border border-slate-200 p-1 shrink-0">
                                @endif
                                <div>
                                    <h4 class="font-bold text-slate-900 text-xs sm:text-sm">{{ $item->product_name }}</h4>
                                    <p class="text-slate-500 text-[11px]">
                                        @if($item->size) Variant: {{ $item->size }} &bull; @endif
                                        @if($item->color) Color: {{ $item->color }} &bull; @endif
                                        Qty: {{ $item->quantity }}
                                    </p>
                                </div>
                            </div>
                            <span class="font-bold text-slate-900">৳{{ number_format($item->total ?: ($item->price * $item->quantity)) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Shipping Destination -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-slate-600 border-t border-slate-100 pt-6">
                <div>
                    <h4 class="font-heading text-sm text-slate-900 font-bold mb-2">Delivery Destination</h4>
                    <p class="font-semibold text-slate-800">{{ $order->customer_name }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city ?: $order->city }} {{ $order->shipping_postal_code ?: $order->postal_code }}</p>
                    <p class="mt-1">Phone: <strong class="text-slate-800">{{ $order->customer_phone }}</strong></p>
                </div>
                <div>
                    <h4 class="font-heading text-sm text-slate-900 font-bold mb-2">Fulfillment Status</h4>
                    <p class="capitalize font-semibold text-slate-800 flex items-center gap-2">
                        <span>Status:</span>
                        <x-order-status-badge type="fulfillment" :status="$order->status ?: $order->order_status" />
                    </p>
                    <p class="mt-2 text-slate-500 text-[11px] leading-relaxed">
                        Your gadget order is being tested and packaged by our team for express courier dispatch.
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                <x-button :href="route('checkout.track', ['order_number' => $order->order_number, 'phone' => $order->customer_phone])" variant="primary" class="flex-1 text-center">
                    Track Order Status
                </x-button>
                <x-button :href="route('shop.index')" variant="secondary" class="flex-1 text-center">
                    Continue Shopping
                </x-button>
            </div>
        </x-card>
    </div>
@endsection
