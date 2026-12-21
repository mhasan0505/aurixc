@extends('admin.layouts.admin')

@section('title', 'Orders & Transactions')
@section('page-title', 'Orders & Transactions Management')

@section('content')
    <div class="space-y-6">
        <!-- Filters & Search -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, name, phone, txn..."
                       class="p-2 border border-slate-300 rounded-lg w-60 focus:outline-none focus:border-amber-500">
                <select name="status" class="p-2 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    <option value="">All Fulfillment Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <select name="payment_status" class="p-2 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition">Filter</button>
                @if(request()->hasAny(['search', 'status', 'payment_status']))
                    <a href="{{ route('admin.orders.index') }}" class="text-rose-600 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Order #</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Gateway</th>
                        <th class="p-4">Payment</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 font-mono font-bold text-slate-900">{{ $order->order_number }}</td>
                            <td class="p-4 text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="p-4">
                                <p class="font-medium text-slate-900">{{ $order->customer_name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="p-4 font-bold text-slate-900">৳{{ number_format($order->total_amount ?: $order->grand_total) }}</td>
                            <td class="p-4 uppercase font-mono text-[10px]">
                                <span class="px-2 py-0.5 rounded bg-slate-100 font-semibold text-slate-800">
                                    {{ $order->payment_method }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td class="p-4 capitalize">
                                <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-700">
                                    {{ $order->status ?: $order->order_status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-amber-600 hover:underline font-semibold">View &amp; Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400">No orders match the filter criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
@endsection
