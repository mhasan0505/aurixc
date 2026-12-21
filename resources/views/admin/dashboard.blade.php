@extends('admin.layouts.admin')

@section('title', 'Overview')
@section('page-title', 'CMS Administration Dashboard')

@section('content')
    <div class="space-y-8">
        <!-- KPI Metrics Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
            <!-- Total Sales -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Sales</span>
                <p class="text-xl font-bold text-slate-900">৳{{ number_format($totalSales) }}</p>
                <span class="text-[10px] text-emerald-600 font-semibold">Cleared Payments</span>
            </div>

            <!-- Total Orders -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Orders</span>
                <p class="text-xl font-bold text-slate-900">{{ $totalOrders }}</p>
                <span class="text-[10px] text-slate-500 font-medium">All Time Orders</span>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Orders</span>
                <p class="text-xl font-bold text-amber-600">{{ $pendingOrders }}</p>
                <span class="text-[10px] text-amber-700 font-medium">Action Required</span>
            </div>

            <!-- Total Products -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Catalog Products</span>
                <p class="text-xl font-bold text-slate-900">{{ $totalProducts }}</p>
                <span class="text-[10px] text-slate-500 font-medium">Active Catalog Items</span>
            </div>

            <!-- Total Customers -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Customers</span>
                <p class="text-xl font-bold text-slate-900">{{ $totalCustomers }}</p>
                <span class="text-[10px] text-slate-500 font-medium">Registered Accounts</span>
            </div>
        </div>

        <!-- Department Breakdown (Fashion, Electronics, Crockeries, Cosmetics) -->
        @if(isset($departmentStats) && $departmentStats->isNotEmpty())
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-800">Departments Overview</h3>
                    <a href="{{ route('admin.categories.index') }}" class="text-xs text-amber-600 hover:underline font-semibold">Manage Categories &rarr;</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($departmentStats as $dept)
                        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between gap-3 hover:border-slate-400 transition">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-slate-900">{{ $dept['name'] }}</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ $dept['product_count'] }} SKUs
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500 pt-2 border-t border-slate-100">
                                <span>Inventory: <strong class="text-slate-800">{{ $dept['stock_units'] }} units</strong></span>
                                <a href="{{ route('admin.products.index') }}" class="text-amber-600 hover:underline font-semibold">View &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Recent Orders & Inventory Alerts -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left 2 Cols: Recent Orders Table -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-slate-800">Recent Orders</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs text-amber-600 hover:underline font-semibold">View All &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="p-3">Order</th>
                                <th class="p-3">Customer</th>
                                <th class="p-3">Amount</th>
                                <th class="p-3">Payment</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-3 font-mono font-bold text-slate-900">{{ $order->order_number }}</td>
                                    <td class="p-3">
                                        <div class="font-medium text-slate-800">{{ $order->customer_name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $order->customer_phone }}</div>
                                    </td>
                                    <td class="p-3 font-semibold text-slate-900">৳{{ number_format($order->total_amount ?: $order->grand_total) }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $order->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $order->payment_status }}
                                        </span>
                                    </td>
                                    <td class="p-3 capitalize">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-700">
                                            {{ $order->status ?: $order->order_status }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-right">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs text-amber-600 hover:underline font-semibold">Manage</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-slate-400">No orders recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right Col: Low Stock Alerts & Quick Shortcuts -->
            <div class="space-y-6">
                <!-- Low Stock Alert -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-sm text-slate-800 flex items-center justify-between">
                        <span>Low Stock Products</span>
                        <span class="text-[10px] bg-rose-100 text-rose-700 font-bold px-2 py-0.5 rounded">Stock &le; 5</span>
                    </h3>

                    <div class="divide-y divide-slate-100 text-xs">
                        @forelse($lowStockProducts as $prod)
                            <div class="py-3 flex items-center justify-between">
                                <div class="space-y-0.5">
                                    <p class="font-medium text-slate-800 truncate max-w-[150px]">{{ $prod->display_name }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">{{ $prod->sku }}</p>
                                </div>
                                <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded">
                                    {{ $prod->stock }} left
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 py-3">All products are adequately stocked.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Admin Actions -->
                <div class="bg-slate-900 text-slate-200 rounded-xl p-6 space-y-3">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-amber-400">Quick Store Actions</h3>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('admin.products.create') }}" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-center font-medium transition">
                            + Add Product
                        </a>
                        <a href="{{ route('admin.banners.create') }}" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-center font-medium transition">
                            + Add Banner
                        </a>
                        <a href="{{ route('admin.coupons.create') }}" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-center font-medium transition">
                            + New Coupon
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-lg text-center font-medium transition">
                            View Orders
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="p-2.5 bg-[#F1C207]/20 text-[#F1C207] hover:bg-[#F1C207]/30 rounded-lg text-center font-bold transition col-span-2 flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>shurjoPay &amp; Store Settings</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
