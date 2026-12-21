<?php

namespace App\Http\Controllers;

use App\Models\Lookbook;
use Illuminate\View\View;

class LookbookController extends Controller
{
    public function index(): View
    {
        $lookbooks = Lookbook::where('is_published', true)
            ->orderBy('sort_order')
            ->latest()
            ->paginate(6);

        return view('front.lookbook.index', compact('lookbooks'));
    }

    public function show(string $slug): View
    {
        $lookbook = Lookbook::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $otherLookbooks = Lookbook::where('id', '!=', $lookbook->id)
            ->where('is_published', true)
            ->take(3)
            ->get();

        return view('front.lookbook.show', compact('lookbook', 'otherLookbooks'));
    }
}
