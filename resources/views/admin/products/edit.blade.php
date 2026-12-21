@extends('admin.layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product: ' . $product->display_name)

@section('content')
    <div class="max-w-4xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Product Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $product->display_name) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    @error('name') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Category *</label>
                    <select name="category_id" required class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Compatibility / Target *</label>
                    <select name="gender" required class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                        <option value="unisex" {{ old('gender', $product->gender) == 'unisex' ? 'selected' : '' }}>Universal / All Devices</option>
                        <option value="men" {{ old('gender', $product->gender) == 'men' ? 'selected' : '' }}>Android / USB-C</option>
                        <option value="women" {{ old('gender', $product->gender) == 'women' ? 'selected' : '' }}>iOS / Lightning & MagSafe</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Regular Price (৳) *</label>
                    <input type="number" step="0.01" name="price" required value="{{ old('price', $product->price) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    @error('price') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Sale Price (৳) (Optional)</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Stock Units *</label>
                    <input type="number" name="stock" required value="{{ old('stock', $product->stock) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">SKU Code</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Technical Specs &amp; Material</label>
                    <input type="text" name="material" value="{{ old('material', $product->material ?: $product->fabric_details) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Variant / Storage / Length (Comma-separated)</label>
                    <input type="text" name="sizes" value="{{ old('sizes', is_array($product->sizes) ? implode(', ', $product->sizes) : '') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Color Options (Comma-separated)</label>
                    <input type="text" name="colors" value="{{ old('colors', is_array($product->colors) ? implode(', ', $product->colors) : '') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Featured Image (Public Path or URL)</label>
                    <input type="text" name="featured_image" value="{{ old('featured_image', $product->featured_image) }}" placeholder="product/Chargers &amp; Power/... or https://..."
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Short Summary</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Full Technical Description</label>
                    <textarea name="description" rows="4" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="sm:col-span-2 flex flex-wrap gap-6 pt-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded text-amber-500">
                        <span class="font-medium text-slate-700">Featured Gadget</span>
                    </label>

                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }} class="rounded text-amber-500">
                        <span class="font-medium text-slate-700">New Tech Drop</span>
                    </label>

                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded text-amber-500">
                        <span class="font-medium text-slate-700">Active &amp; Published</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Update Product</button>
            </div>
        </form>
    </div>
@endsection
