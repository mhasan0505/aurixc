@extends('admin.layouts.admin')

@section('title', 'Edit Lookbook Campaign')
@section('page-title', 'Edit Story: ' . $lookbook->title)

@section('content')
    <div class="max-w-2xl bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.lookbooks.update', $lookbook->id) }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Campaign Title *</label>
                <input type="text" name="title" required value="{{ old('title', $lookbook->title) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('title') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $lookbook->slug) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg font-mono focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Season / Theme</label>
                <input type="text" name="season" value="{{ old('season', $lookbook->season) }}"
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Cover Image (Public Path or URL) *</label>
                <input type="text" name="image_path" required value="{{ old('image_path', $lookbook->cover_image ?: $lookbook->image_path) }}" placeholder="product/banner-04.jpg or https://..."
                       class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">
                @error('image_path') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Short Excerpt</label>
                <textarea name="excerpt" rows="2" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('excerpt', $lookbook->excerpt) }}</textarea>
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-700">Campaign Editorial Narrative</label>
                <textarea name="content" rows="6" class="w-full p-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-amber-500">{{ old('content', $lookbook->content ?: $lookbook->description) }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $lookbook->is_published) ? 'checked' : '' }} class="rounded text-amber-500">
                    <span class="font-medium text-slate-700">Publish Immediately on Storefront</span>
                </label>
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end space-x-3">
                <a href="{{ route('admin.lookbooks.index') }}" class="px-5 py-2.5 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded-lg uppercase tracking-wider transition">Update Story</button>
            </div>
        </form>
    </div>
@endsection
