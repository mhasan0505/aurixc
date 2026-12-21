<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSales = Order::where('payment_status', 'paid')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::where('is_active', true)->count();
        $totalCustomers = User::where('role', 'customer')->count();

        $departmentStats = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('children')
            ->get()
            ->map(function (Category $dept) {
                $catIds = $dept->children->pluck('id')->push($dept->id);

                return [
                    'id' => $dept->id,
                    'name' => $dept->name,
                    'slug' => $dept->slug,
                    'product_count' => Product::whereIn('category_id', $catIds)->where('is_active', true)->count(),
                    'stock_units' => (int) Product::whereIn('category_id', $catIds)->where('is_active', true)->sum('stock'),
                ];
            });

        $recentOrders = Order::with('items')->latest()->take(8)->get();
        $lowStockProducts = Product::where('is_active', true)->where('stock', '<=', 5)->take(5)->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalCustomers',
            'departmentStats',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
