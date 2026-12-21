@extends('admin.layouts.admin')

@section('title', 'Products Catalog')
@section('page-title', 'Products Catalog Management')

@section('content')
    <div class="space-y-6">
        <!-- Action & Search Bar -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or SKU..."
                       class="p-2 border border-slate-300 rounded-lg w-64 focus:outline-none focus:border-amber-500">
                <select name="category_id" class="p-2 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700 transition">Filter</button>
                @if(request()->hasAny(['search', 'category_id']))
                    <a href="{{ route('admin.products.index') }}" class="text-rose-600 hover:underline">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.products.create') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg transition uppercase tracking-wider text-xs">
                + New Product
            </a>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Product</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4">Department</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 flex items-center space-x-3">
                                <img src="{{ $prod->primary_image_url }}" alt="" class="w-10 h-12 object-cover rounded bg-slate-900">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $prod->display_name }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">SKU: {{ $prod->sku }}</p>
                                </div>
                            </td>
                            <td class="p-4 text-slate-600">{{ $prod->category->name ?? 'None' }}</td>
                            <td class="p-4">
                                <span class="font-bold text-slate-900">৳{{ number_format($prod->effective_price) }}</span>
                                @if($prod->sale_price)
                                    <span class="text-[10px] text-slate-400 line-through block">৳{{ number_format($prod->price) }}</span>
                                @endif
                            </td>
                            <td class="p-4 font-semibold {{ $prod->stock <= 5 ? 'text-rose-600' : 'text-slate-700' }}">
                                {{ $prod->stock }} pcs
                            </td>
                            <td class="p-4 capitalize text-slate-600">{{ $prod->gender }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $prod->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $prod->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-3">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-amber-600 hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400">No products found in catalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
