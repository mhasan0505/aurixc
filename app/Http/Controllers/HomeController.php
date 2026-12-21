<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Lookbook;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::active()->get();

        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->withCount('products');
            }])
            ->withCount('products')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        foreach ($categories as $category) {
            $category->total_count = $category->products_count + $category->children->sum('products_count');
        }

        $featuredProducts = Product::active()
            ->with(['category.parent', 'images'])
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::active()
            ->with(['category.parent', 'images'])
            ->where('is_new_arrival', true)
            ->latest()
            ->take(8)
            ->get();

        $categorySpotlights = [];
        foreach ($categories as $parentCat) {
            $ids = $parentCat->children->pluck('id')->push($parentCat->id);
            $categorySpotlights[$parentCat->slug] = Product::active()
                ->with(['category', 'images'])
                ->whereIn('category_id', $ids)
                ->latest()
                ->take(4)
                ->get();
        }

        $lookbooks = Lookbook::where('is_published', true)
            ->orderBy('sort_order')
            ->latest()
            ->take(2)
            ->get();

        return view('front.home', compact(
            'banners',
            'categories',
            'featuredProducts',
            'newArrivals',
            'categorySpotlights',
            'lookbooks'
        ));
    }
}
