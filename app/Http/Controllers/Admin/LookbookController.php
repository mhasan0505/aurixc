<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lookbook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LookbookController extends Controller
{
    public function index(): View
    {
        $lookbooks = Lookbook::orderBy('sort_order')->paginate(10);

        return view('admin.lookbooks.index', compact('lookbooks'));
    }

    public function create(): View
    {
        return view('admin.lookbooks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:lookbooks,slug',
            'season' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'image_path' => 'required|string|max:2048',
            'sort_order' => 'nullable|integer',
            'is_published' => 'boolean',
        ]);

        Lookbook::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?: Str::slug($validated['title']),
            'season' => $validated['season'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'description' => $validated['content'] ?? null,
            'content' => $validated['content'] ?? null,
            'image_path' => $validated['image_path'],
            'cover_image' => $validated['image_path'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.lookbooks.index')->with('success', 'Lookbook story created.');
    }

    public function edit(Lookbook $lookbook): View
    {
        return view('admin.lookbooks.edit', compact('lookbook'));
    }

    public function update(Request $request, Lookbook $lookbook): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:lookbooks,slug,'.$lookbook->id,
            'season' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'image_path' => 'required|string|max:2048',
            'sort_order' => 'nullable|integer',
            'is_published' => 'boolean',
        ]);

        $lookbook->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?: Str::slug($validated['title']),
            'season' => $validated['season'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'description' => $validated['content'] ?? null,
            'content' => $validated['content'] ?? null,
            'image_path' => $validated['image_path'],
            'cover_image' => $validated['image_path'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.lookbooks.index')->with('success', 'Lookbook story updated.');
    }

    public function destroy(Lookbook $lookbook): RedirectResponse
    {
        $lookbook->delete();

        return redirect()->route('admin.lookbooks.index')->with('success', 'Lookbook deleted.');
    }
}
