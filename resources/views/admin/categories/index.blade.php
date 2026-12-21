@extends('admin.layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories & Departments')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <p class="text-xs text-slate-500">Organize Fashion, Electronics, Crockeries, Cosmetics, and subcategories.</p>
            <a href="{{ route('admin.categories.create') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition">
                + New Category
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Category</th>
                        <th class="p-4">Slug</th>
                        <th class="p-4">Products</th>
                        <th class="p-4">Featured</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 flex items-center space-x-3">
                                @if($cat->image)
                                    <img src="{{ $cat->image }}" alt="" class="w-10 h-10 object-cover rounded bg-slate-900">
                                @endif
                                <div>
                                    <p class="font-bold text-slate-900">{{ $cat->name }}</p>
                                    <p class="text-[10px] text-slate-400 line-clamp-1">{{ $cat->description }}</p>
                                </div>
                            </td>
                            <td class="p-4 font-mono text-slate-500">{{ $cat->slug }}</td>
                            <td class="p-4 font-semibold text-slate-700">{{ $cat->products_count }} products</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $cat->is_featured ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $cat->is_featured ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $cat->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="p-4 text-right space-x-3">
                                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="text-amber-600 hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-4 border-t border-slate-200">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
