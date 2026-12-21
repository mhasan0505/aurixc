@extends('admin.layouts.admin')

@section('title', 'Edit Hero Banner')
@section('page-title', 'Edit Banner: ' . $banner->title)

@section('content')
    <div class="max-w-xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Headline Title *</label>
                <input type="text" name="title" required value="{{ old('title', $banner->title) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('title') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Sub-headline Description</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Badge Tag (Optional)</label>
                <input type="text" name="tag" value="{{ old('tag', $banner->tag) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                </div>
                <div class="space-y-1">
                    <label class="font-semibold text-slate-700">Target URL</label>
                    <input type="text" name="button_url" value="{{ old('button_url', $banner->button_url) }}"
                           class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Image (Public Path or URL) *</label>
                <input type="text" name="image_path" required value="{{ old('image_path', $banner->image_path) }}" placeholder="product/banner-01.jpg or https://..."
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('image_path') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Display Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Banner Active on Storefront</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Update Banner</button>
            </div>
        </form>
    </div>
@endsection
