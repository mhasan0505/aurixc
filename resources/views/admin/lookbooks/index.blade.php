@extends('admin.layouts.admin')

@section('title', 'Tech Guides')
@section('page-title', 'Gadget Guides & Tech Stories')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <p class="text-xs text-slate-500">Publish gadget buying guides, setups, and tech gear showcases.</p>
            <a href="{{ route('admin.lookbooks.create') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition">
                + New Guide Story
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Cover</th>
                        <th class="p-4">Story Title</th>
                        <th class="p-4">Season</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($lookbooks as $lookbook)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4">
                                <img src="{{ $lookbook->display_image }}" alt="" class="w-16 h-10 object-cover rounded bg-slate-900">
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900">{{ $lookbook->title }}</p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $lookbook->slug }}</p>
                            </td>
                            <td class="p-4 text-slate-600">{{ $lookbook->season ?: 'General' }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $lookbook->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $lookbook->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-3">
                                <a href="{{ route('admin.lookbooks.edit', $lookbook->id) }}" class="text-amber-600 hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.lookbooks.destroy', $lookbook->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this lookbook story?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-400">No lookbook campaigns found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $lookbooks->links() }}
            </div>
        </div>
    </div>
@endsection
