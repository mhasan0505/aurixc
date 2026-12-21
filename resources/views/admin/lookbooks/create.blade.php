@extends('admin.layouts.admin')

@section('title', 'Add Tech Guide')
@section('page-title', 'Create Tech Guide / Story')

@section('content')
    <div class="max-w-2xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.lookbooks.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Guide Title *</label>
                <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. The Ultimate Desk Setup &amp; Fast Power Station Guide"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('title') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="ultimate-desk-setup-guide"
                       class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Category / Theme</label>
                <input type="text" name="season" value="{{ old('season') }}" placeholder="e.g. Workspace Power &amp; Productivity"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Cover Image (Public Path or URL) *</label>
                <input type="text" name="image_path" required value="{{ old('image_path') }}" placeholder="product/Chargers &amp; Power/... or https://..."
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('image_path') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Short Excerpt</label>
                <textarea name="excerpt" rows="2" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('excerpt') }}</textarea>
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Guide Narrative &amp; Review</label>
                <textarea name="content" rows="6" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('content') }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Publish Immediately on Storefront</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.lookbooks.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Save Story</button>
            </div>
        </form>
    </div>
@endsection
