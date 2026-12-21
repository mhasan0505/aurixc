<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images']);

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'gender' => 'required|in:men,women,unisex',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'material' => 'nullable|string',
            'sizes' => 'nullable|string', // comma separated in form
            'colors' => 'nullable|string', // comma separated in form
            'featured_image' => 'nullable|string|max:2048',
            'featured_image_file' => 'nullable|image|max:4096',
            'gallery_urls' => 'nullable|string', // newline separated
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $sizes = ! empty($validated['sizes']) ? array_map('trim', explode(',', $validated['sizes'])) : ['Standard'];
        $colors = ! empty($validated['colors']) ? array_map('trim', explode(',', $validated['colors'])) : ['Standard'];

        $featuredImagePath = $validated['featured_image'] ?? null;
        if ($request->hasFile('featured_image_file')) {
            $file = $request->file('featured_image_file');
            $filename = Str::slug($validated['name']).'-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $featuredImagePath = 'uploads/products/'.$filename;
        }

        $product = Product::create([
            'name' => $validated['name'],
            'title' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'sku' => ($validated['sku'] ?? null) ?: ('AUX-'.strtoupper(Str::random(6))),
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'],
            'gender' => $validated['gender'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'material' => $validated['material'] ?? null,
            'fabric_details' => $validated['material'] ?? null,
            'sizes' => $sizes,
            'colors' => $colors,
            'featured_image' => $featuredImagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (! empty($validated['gallery_urls'])) {
            $urls = array_filter(array_map('trim', explode("\n", $validated['gallery_urls'])));
            foreach ($urls as $idx => $url) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $url,
                    'is_primary' => $idx === 0,
                    'sort_order' => $idx,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku,'.$product->id,
            'gender' => 'required|in:men,women,unisex',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'material' => 'nullable|string',
            'sizes' => 'nullable|string',
            'colors' => 'nullable|string',
            'featured_image' => 'nullable|string|max:2048',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $sizes = ! empty($validated['sizes']) ? array_map('trim', explode(',', $validated['sizes'])) : $product->sizes;
        $colors = ! empty($validated['colors']) ? array_map('trim', explode(',', $validated['colors'])) : $product->colors;

        $product->update([
            'name' => $validated['name'],
            'title' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'stock' => $validated['stock'],
            'sku' => ($validated['sku'] ?? null) ?: $product->sku,
            'gender' => $validated['gender'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'material' => $validated['material'] ?? null,
            'fabric_details' => $validated['material'] ?? null,
            'sizes' => $sizes,
            'colors' => $colors,
            'featured_image' => $validated['featured_image'] ?? $product->featured_image,
            'is_featured' => $request->boolean('is_featured'),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
