@extends('admin.layouts.admin')

@section('title', 'Add Hero Banner')
@section('page-title', 'Create Hero Banner')

@section('content')
    <div class="max-w-xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.banners.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Headline Title *</label>
                <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. Fast Wireless MagSafe Power Bank"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('title') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Sub-headline Description</label>
                <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="e.g. 20W Power Delivery &amp; High-Speed Dual Output"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Badge Tag (Optional)</label>
                <input type="text" name="tag" value="{{ old('tag') }}" placeholder="e.g. 40% OFF Tech Week"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text', 'Explore Collection') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Target URL</label>
                    <input type="text" name="button_url" value="{{ old('button_url', '/shop?category=power-bank-portable-power') }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Image (Public Path or URL) *</label>
                <input type="text" name="image_path" required value="{{ old('image_path') }}" placeholder="product/Power Bank &amp; Portable Power/... or https://..."
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('image_path') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Display Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 1) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Banner Active on Storefront</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Save Banner</button>
            </div>
        </form>
    </div>
@endsection
