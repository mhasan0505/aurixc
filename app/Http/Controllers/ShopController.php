<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()->with(['category', 'images']);

        if ($request->filled('category')) {
            $categorySlug = $request->query('category');
            $targetCategory = Category::where('slug', $categorySlug)->first();
            if ($targetCategory) {
                $categoryIds = Category::where('id', $targetCategory->id)
                    ->orWhere('parent_id', $targetCategory->id)
                    ->pluck('id');
                $query->whereIn('category_id', $categoryIds);
            }
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->query('gender'));
        }

        if ($request->filled('brand')) {
            $brand = $request->query('brand');
            $query->where(function ($q) use ($brand) {
                $q->where('name', 'like', "%{$brand}%")
                    ->orWhere('title', 'like', "%{$brand}%")
                    ->orWhere('description', 'like', "%{$brand}%")
                    ->orWhere('fabric_details', 'like', "%{$brand}%")
                    ->orWhere('material', 'like', "%{$brand}%");
            });
        }

        if ($request->filled('type')) {
            $type = $request->query('type');
            $query->where(function ($q) use ($type) {
                $q->where('name', 'like', "%{$type}%")
                    ->orWhere('title', 'like', "%{$type}%")
                    ->orWhere('short_description', 'like', "%{$type}%")
                    ->orWhere('description', 'like', "%{$type}%");
            });
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular' => $query->orderBy('is_bestseller', 'desc')->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $parentCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->withCount('products')->orderBy('sort_order');
            }])
            ->withCount('products')
            ->get();

        foreach ($parentCategories as $pCat) {
            $pCat->total_count = $pCat->products_count + $pCat->children->sum('products_count');
        }

        $categories = Category::where('is_active', true)->withCount('products')->get();
        $selectedCategory = $request->filled('category')
            ? Category::where('slug', $request->query('category'))->with('parent')->first()
            : null;
        $selectedBrand = $request->query('brand');
        $selectedType = $request->query('type');

        return view('front.shop.index', compact('products', 'categories', 'parentCategories', 'selectedCategory', 'selectedBrand', 'selectedType'));
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->with(['category', 'images', 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->with(['category', 'images'])
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        return view('front.shop.show', compact('product', 'relatedProducts'));
    }
}
