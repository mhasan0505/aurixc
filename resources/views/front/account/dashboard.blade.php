@extends('front.layouts.app')

@section('title', 'Customer Dashboard | Aurixc')

@section('content')
    <div class="bg-white text-slate-900 py-8 sm:py-10 border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Customer Account</span>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">Welcome, {{ $user->name }}</h1>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs uppercase tracking-wider font-bold text-slate-700 hover:text-rose-600 border border-slate-200 hover:border-rose-200 bg-slate-50 px-4 py-2 rounded-xl transition shadow-sm">
                    Sign Out
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
        <!-- Profile details -->
        <x-card class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs border-slate-200 shadow-sm">
            <div>
                <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Customer Name</span>
                <span class="font-bold text-slate-900 text-sm">{{ $user->name }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Email Address</span>
                <span class="font-semibold text-slate-800">{{ $user->email }}</span>
            </div>
            <div>
                <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Phone</span>
                <span class="font-semibold text-slate-800">{{ $user->phone ?: 'Not recorded' }}</span>
            </div>
        </x-card>

        <!-- Orders list -->
        <x-card class="overflow-hidden space-y-4 p-4 sm:p-6 border-slate-200 shadow-sm">
            <h2 class="font-heading text-lg sm:text-xl text-slate-900 font-bold">Order History</h2>

            @if($orders->isEmpty())
                <div class="text-center py-10 text-xs text-slate-500 space-y-3">
                    <p>You have not placed any orders yet.</p>
                    <x-button :href="route('shop.index')" variant="primary">
                        Explore Gadget Catalog
                    </x-button>
                </div>
            @else
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <table class="w-full text-left text-xs min-w-[600px]">
                        <thead class="bg-slate-50 uppercase text-[10px] text-slate-600 tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="p-3">Order Number</th>
                                <th class="p-3">Date</th>
                                <th class="p-3">Items</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Payment</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($orders as $ord)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="p-3 font-mono font-bold text-slate-900">{{ $ord->order_number }}</td>
                                    <td class="p-3 text-slate-500">{{ $ord->created_at->format('M d, Y') }}</td>
                                    <td class="p-3 font-medium text-slate-700">{{ $ord->items->count() }} item(s)</td>
                                    <td class="p-3 font-bold text-slate-900">৳{{ number_format($ord->total_amount ?: $ord->grand_total) }}</td>
                                    <td class="p-3 uppercase">
                                        <x-order-status-badge type="payment" :status="$ord->payment_status" />
                                    </td>
                                    <td class="p-3 capitalize font-medium">
                                        <x-order-status-badge type="fulfillment" :status="$ord->status ?: $ord->order_status" />
                                    </td>
                                    <td class="p-3 text-right space-x-2">
                                        <a href="{{ route('checkout.success', $ord->order_number) }}" class="text-slate-900 hover:underline font-bold">Receipt</a>
                                        <span class="text-slate-300">|</span>
                                        <a href="{{ route('checkout.track', ['order_number' => $ord->order_number, 'phone' => $ord->customer_phone]) }}" class="text-slate-700 hover:text-slate-900 font-semibold">Track</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </x-card>
    </div>
@endsection
