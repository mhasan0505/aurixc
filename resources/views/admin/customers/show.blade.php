@extends('admin.layouts.admin')

@section('title', 'Customer Profile')
@section('page-title', 'Patron Profile: ' . $customer->name)

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.customers.index') }}" class="text-xs text-slate-500 hover:text-slate-800">&larr; Back to all patrons</a>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-6 text-xs">
            <div>
                <span class="text-slate-400 block text-[10px] uppercase">Patron Name</span>
                <span class="font-bold text-slate-900 text-sm">{{ $customer->name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase">Email</span>
                <span class="font-medium text-slate-800">{{ $customer->email }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase">Contact Phone</span>
                <span class="font-medium text-slate-800">{{ $customer->phone ?: 'None' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase">Lifetime Cleared Volume</span>
                <span class="font-bold text-amber-600 text-sm">৳{{ number_format($totalSpent) }}</span>
            </div>
        </div>

        <!-- Orders by this customer -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h3 class="font-bold text-sm text-slate-800 border-b border-slate-200 pb-3">Order History</h3>
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="p-3">Order #</th>
                        <th class="p-3">Date</th>
                        <th class="p-3">Items</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Payment</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->orders as $order)
                        <tr>
                            <td class="p-3 font-mono font-bold text-slate-900">{{ $order->order_number }}</td>
                            <td class="p-3 text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="p-3">{{ $order->items->count() }} piece(s)</td>
                            <td class="p-3 font-bold text-slate-900">৳{{ number_format($order->total_amount ?: $order->grand_total) }}</td>
                            <td class="p-3 uppercase">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_status }} ({{ $order->payment_method }})
                                </span>
                            </td>
                            <td class="p-3 capitalize font-medium text-slate-700">
                                {{ $order->status ?: $order->order_status }}
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-amber-600 hover:underline font-semibold">View Order</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-400">No orders placed by this patron.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
