@extends('admin.layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order #' . $order->order_number)

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Back to all orders</a>
            <span class="text-xs font-mono text-slate-400">Recorded on {{ $order->created_at->format('F d, Y h:i A') }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left 2 cols: Items & shurjoPay Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Items Table -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-200 pb-3">Acquired Ensembles</h3>
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="p-3">Piece</th>
                                <th class="p-3">Size / Color</th>
                                <th class="p-3">Unit Price</th>
                                <th class="p-3">Quantity</th>
                                <th class="p-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="p-3 flex items-center space-x-3">
                                        @if($item->product_image)
                                            <img src="{{ $item->product_image }}" alt="" class="w-10 h-12 object-cover rounded bg-slate-900">
                                        @endif
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $item->product_name }}</p>
                                            <p class="text-[10px] text-slate-400 font-mono">{{ $item->product_sku }}</p>
                                        </div>
                                    </td>
                                    <td class="p-3 text-slate-600">
                                        {{ $item->size ?: 'Standard' }} / {{ $item->color ?: 'Standard' }}
                                    </td>
                                    <td class="p-3 text-slate-600">৳{{ number_format($item->price) }}</td>
                                    <td class="p-3 text-slate-900 font-semibold">{{ $item->quantity }}</td>
                                    <td class="p-3 text-right font-bold text-slate-900">৳{{ number_format($item->total ?: ($item->price * $item->quantity)) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="border-t border-slate-200 pt-3 space-y-1.5 text-xs text-slate-600 max-w-xs ml-auto">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="font-semibold text-slate-900">৳{{ number_format($order->subtotal) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Discount ({{ $order->coupon_code }}):</span>
                                <span>-৳{{ number_format($order->discount_amount) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span>Courier Fee:</span>
                            <span class="font-semibold text-slate-900">৳{{ number_format($order->shipping_fee ?: $order->shipping_cost) }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-bold text-slate-900 border-t border-slate-200 pt-2">
                            <span>Total Due:</span>
                            <span>৳{{ number_format($order->total_amount ?: $order->grand_total) }}</span>
                        </div>
                    </div>
                </div>

                <!-- shurjoPay Transaction Verification Block -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-200 pb-3 flex items-center justify-between">
                        <span>Payment &amp; shurjoPay Gateway Verification</span>
                        <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $order->payment_status }}
                        </span>
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">Payment Method</span>
                            <span class="font-bold text-slate-800 uppercase">{{ $order->payment_method }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">Transaction / Trx ID</span>
                            <span class="font-mono text-slate-800 font-semibold">{{ $order->transaction_id ?: ($order->bank_trx_id ?: 'None recorded') }}</span>
                        </div>
                        @if($order->shurjopay_order_id)
                            <div>
                                <span class="text-slate-400 block text-[10px] uppercase">shurjoPay Order ID</span>
                                <span class="font-mono text-slate-800 font-semibold">{{ $order->shurjopay_order_id }}</span>
                            </div>
                        @endif
                    </div>

                    @if($order->payment_data)
                        <div class="pt-2">
                            <span class="text-slate-400 block text-[10px] uppercase mb-1">shurjoPay Verification Payload:</span>
                            <pre class="bg-slate-900 text-emerald-400 p-3 rounded-lg text-[10px] font-mono overflow-x-auto">{{ json_encode($order->payment_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Col: Status Management & Customer Details -->
            <div class="space-y-6">
                <!-- Status Updater Form -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-200 pb-3">Fulfillment &amp; Status</h3>

                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4 text-xs">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-1">
                            <label class="font-semibold text-slate-700">Fulfillment Status</label>
                            <select name="status" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                                <option value="pending" {{ ($order->status ?: $order->order_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ ($order->status ?: $order->order_status) == 'processing' ? 'selected' : '' }}>Processing / Tailoring</option>
                                <option value="shipped" {{ ($order->status ?: $order->order_status) == 'shipped' ? 'selected' : '' }}>Shipped / Dispatched</option>
                                <option value="delivered" {{ ($order->status ?: $order->order_status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ ($order->status ?: $order->order_status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="font-semibold text-slate-700">Payment Status</label>
                            <select name="payment_status" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                <option value="cancelled" {{ $order->payment_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-2.5 rounded-lg uppercase tracking-wider text-xs transition">
                            Update Order
                        </button>
                    </form>
                </div>

                <!-- Customer Details -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-3 text-xs">
                    <h3 class="font-bold text-sm text-slate-800 border-b border-slate-200 pb-2">Patron Details</h3>
                    <p class="font-bold text-slate-900">{{ $order->customer_name }}</p>
                    <p class="text-slate-600">Email: {{ $order->customer_email }}</p>
                    <p class="text-slate-600">Phone: {{ $order->customer_phone }}</p>
                    <div class="border-t border-slate-100 pt-2">
                        <span class="text-[10px] text-slate-400 uppercase block">Shipping Address:</span>
                        <p class="text-slate-700">{{ $order->shipping_address }}</p>
                        <p class="text-slate-700">{{ $order->shipping_city ?: $order->city }} {{ $order->shipping_postal_code ?: $order->postal_code }}</p>
                    </div>
                    @if($order->order_notes)
                        <div class="border-t border-slate-100 pt-2">
                            <span class="text-[10px] text-slate-400 uppercase block">Patron Notes:</span>
                            <p class="text-slate-700 italic">“{{ $order->order_notes }}”</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
