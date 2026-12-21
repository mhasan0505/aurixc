@extends('front.layouts.app')

@section('title', 'Track Order Status | Aurixc')

@section('content')
    <x-page-header
        tag="Order Tracking"
        title="Track Your Gadget Order"
        subtitle="Check real-time fulfillment and courier dispatch status across Bangladesh."
    />

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <!-- Search Card -->
        <x-card class="p-6 sm:p-8 space-y-6">
            <h2 class="font-heading text-lg sm:text-xl text-slate-900 font-bold">Lookup Order Status</h2>
            <form action="{{ route('checkout.track') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <x-input
                    label="Order Number"
                    name="order_number"
                    :value="request('order_number')"
                    placeholder="e.g. ZTS-20260916-001"
                    :required="true"
                    class="uppercase font-mono"
                />

                <x-input
                    label="Customer Phone (Optional)"
                    name="phone"
                    :value="request('phone')"
                    placeholder="01711000000"
                />

                <div class="sm:col-span-2 pt-2">
                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-md transition duration-200">
                        Check Real-Time Status &rarr;
                    </button>
                </div>
            </form>
        </x-card>

        <!-- Tracking Results Display -->
        @if(request()->filled('order_number'))
            @if($order)
                <x-card class="mt-6 p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center border-b border-slate-100 pb-4 gap-2">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Order Tracking</span>
                            <h3 class="font-heading text-lg sm:text-xl text-slate-900 font-bold font-mono">{{ $order->order_number }}</h3>
                        </div>
                        <div class="text-xs">
                            <span class="text-slate-500">Order Placed:</span>
                            <span class="font-bold text-slate-800">{{ $order->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <!-- Visual Timeline Stepper -->
                    @php
                        $currentStatus = $order->status ?: $order->order_status;
                        $steps = ['pending', 'processing', 'shipped', 'delivered'];
                        $stepIndex = array_search($currentStatus, $steps);
                        if ($stepIndex === false) { $stepIndex = 0; }
                    @endphp
                    <div class="py-4">
                        <div class="grid grid-cols-4 gap-2 text-center text-xs relative">
                            <!-- Pending -->
                            <div class="space-y-1.5">
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs {{ $stepIndex >= 0 ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-400' }}">1</div>
                                <span class="font-bold text-[11px] sm:text-xs {{ $stepIndex >= 0 ? 'text-slate-900' : 'text-slate-400' }}">Received</span>
                            </div>
                            <!-- Processing -->
                            <div class="space-y-1.5">
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs {{ $stepIndex >= 1 ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-400' }}">2</div>
                                <span class="font-bold text-[11px] sm:text-xs {{ $stepIndex >= 1 ? 'text-slate-900' : 'text-slate-400' }}">Testing &amp; QC</span>
                            </div>
                            <!-- Shipped -->
                            <div class="space-y-1.5">
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs {{ $stepIndex >= 2 ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-400' }}">3</div>
                                <span class="font-bold text-[11px] sm:text-xs {{ $stepIndex >= 2 ? 'text-slate-900' : 'text-slate-400' }}">Dispatched</span>
                            </div>
                            <!-- Delivered -->
                            <div class="space-y-1.5">
                                <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold text-xs {{ $stepIndex >= 3 ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-400' }}">4</div>
                                <span class="font-bold text-[11px] sm:text-xs {{ $stepIndex >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">Delivered</span>
                            </div>
                        </div>
                    </div>

                    <!-- Details Summary -->
                    <div class="bg-slate-50 p-4 sm:p-5 rounded-2xl border border-slate-200 grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Customer</span>
                            <span class="font-bold text-slate-900">{{ $order->customer_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold mb-1">Payment Method</span>
                            <span class="font-bold text-slate-900 uppercase mr-1">{{ $order->payment_method }}</span>
                            <x-order-status-badge type="payment" :status="$order->payment_status" />
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Total Amount</span>
                            <span class="font-extrabold text-slate-900">৳{{ number_format($order->total_amount ?: $order->grand_total) }}</span>
                        </div>
                    </div>
                </x-card>
            @else
                <div class="mt-6 bg-rose-50 border border-rose-200 text-rose-800 p-6 rounded-2xl text-center text-xs space-y-2">
                    <p class="font-bold text-sm">Order Record Not Found</p>
                    <p class="text-rose-700">We could not find an order matching reference "{{ request('order_number') }}". Please verify your order number or contact Aurixc customer support at +880 1700-000000.</p>
                </div>
            @endif
        @endif
    </div>
@endsection
