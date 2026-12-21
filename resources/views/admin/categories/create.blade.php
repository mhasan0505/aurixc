@extends('admin.layouts.admin')

@section('title', 'Add Category')
@section('page-title', 'Create Gadget Category')

@section('content')
    <div class="max-w-xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Category Name *</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Audio &amp; Earphones"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('name') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Slug (URL identifier)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="audio-earphones"
                       class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Image (Public Path or URL)</label>
                <input type="text" name="image" value="{{ old('image') }}" placeholder="product/Audio &amp; Earphones/... or https://..."
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Description</label>
                <textarea name="description" rows="3" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center space-x-6 pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Feature on Homepage</span>
                </label>

                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Active</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Save Category</button>
            </div>
        </form>
    </div>
@endsection
