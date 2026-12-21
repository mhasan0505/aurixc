@extends('admin.layouts.admin')

@section('title', 'Add New Product')
@section('page-title', 'Create Product')

@section('content')
    <div class="max-w-4xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Product Name *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Tailored Linen Blazer, ANC Earbuds, Stoneware Set..."
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    @error('name') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Category *</label>
                    <select name="category_id" required class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Audience / Department *</label>
                    <select name="gender" required class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                        <option value="unisex" {{ old('gender') == 'unisex' ? 'selected' : '' }}>Unisex / All</option>
                        <option value="men" {{ old('gender') == 'men' ? 'selected' : '' }}>Men</option>
                        <option value="women" {{ old('gender') == 'women' ? 'selected' : '' }}>Women</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Regular Price (৳) *</label>
                    <input type="number" step="0.01" name="price" required value="{{ old('price') }}" placeholder="2500"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                    @error('price') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Sale Price (৳) (Optional)</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price') }}" placeholder="1990"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Stock Units *</label>
                    <input type="number" name="stock" required value="{{ old('stock', 15) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">SKU Code (Auto-generated if empty)</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" placeholder="e.g. AUX-FSH-106"
                           class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Material / Formula / Specs</label>
                    <input type="text" name="material" value="{{ old('material') }}" placeholder="e.g. 100% Linen / Ceramic Stoneware / Vitamin C Serum"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Sizes / Editions (Comma-separated)</label>
                    <input type="text" name="sizes" value="{{ old('sizes', 'Standard') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Color / Shade Options (Comma-separated)</label>
                    <input type="text" name="colors" value="{{ old('colors', 'Ivory, Obsidian Black') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Upload Featured Image</label>
                    <input type="file" name="featured_image_file" accept="image/*"
                           class="w-full p-2 border border-slate-300 rounded-lg text-xs focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Or Image Path / URL</label>
                    <input type="text" name="featured_image" value="{{ old('featured_image') }}" placeholder="images/aurixc/... or https://..."
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Gallery Image Paths (One per line)</label>
                    <textarea name="gallery_urls" rows="3" placeholder="product/product-01.jpg&#10;product/product-detail-01.jpg"
                              class="w-full p-2.5 border border-slate-300 rounded-lg font-mono text-[11px] focus:outline-none focus:border-amber-500">{{ old('gallery_urls') }}</textarea>
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Short Summary</label>
                    <input type="text" name="short_description" value="{{ old('short_description') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1 sm:col-span-2">
                    <label class="font-semibold text-slate-700">Full Technical Description</label>
                    <textarea name="description" rows="4" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('description') }}</textarea>
                </div>

                <div class="sm:col-span-2 flex flex-wrap gap-6 pt-2">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded text-amber-500">
                        <span class="font-medium text-slate-700">Featured Product</span>
                    </label>

                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', true) ? 'checked' : '' }} class="rounded text-amber-500">
                        <span class="font-medium text-slate-700">New Arrival</span>
                    </label>

                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-amber-500">
                        <span class="font-medium text-slate-700">Active &amp; Published</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Save Product</button>
            </div>
        </form>
    </div>
@endsection
