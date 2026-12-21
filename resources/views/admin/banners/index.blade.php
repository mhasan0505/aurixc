@extends('admin.layouts.admin')

@section('title', 'Hero Banners')
@section('page-title', 'Homepage Hero Banners')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <p class="text-xs text-slate-500">Manage high-impact photography and promotional calls-to-action on the homepage.</p>
            <a href="{{ route('admin.banners.create') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition">
                + New Banner
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Visual</th>
                        <th class="p-4">Title &amp; Subtitle</th>
                        <th class="p-4">Tag</th>
                        <th class="p-4">Button</th>
                        <th class="p-4">Order</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($banners as $banner)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4">
                                <img src="{{ $banner->image_path }}" alt="" class="w-16 h-10 object-cover rounded bg-slate-900">
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900">{{ $banner->title }}</p>
                                <p class="text-[10px] text-slate-400 line-clamp-1">{{ $banner->subtitle }}</p>
                            </td>
                            <td class="p-4">
                                @if($banner->tag)
                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold text-[10px]">{{ $banner->tag }}</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-600">
                                {{ $banner->button_text }} &rarr; <span class="font-mono text-[10px] text-slate-400">{{ $banner->button_url }}</span>
                            </td>
                            <td class="p-4 font-mono font-semibold">{{ $banner->sort_order }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $banner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $banner->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-3">
                                <a href="{{ route('admin.banners.edit', $banner->id) }}" class="text-amber-600 hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this hero banner?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-400">No hero banners created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $banners->links() }}
            </div>
        </div>
    </div>
@endsection
