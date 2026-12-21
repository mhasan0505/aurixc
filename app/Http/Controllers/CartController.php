<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $couponCode = session()->get('coupon_code');
        $discount = 0;
        $coupon = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValidFor($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                session()->forget(['coupon_code', 'coupon_discount']);
            }
        }

        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 6000);
        $shippingFee = ($subtotal >= $freeShippingThreshold || $subtotal == 0) ? 0 : (float) Setting::get('shipping_cost_standard', 120);
        $total = max(0, $subtotal - $discount + $shippingFee);

        return view('front.cart.index', compact('cart', 'subtotal', 'discount', 'shippingFee', 'total', 'coupon', 'freeShippingThreshold'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = (int) $request->input('quantity', 1);
        $size = $request->input('size', $product->sizes[0] ?? 'Standard');
        $color = $request->input('color', $product->colors[0] ?? 'Default');

        $cartKey = "{$product->id}-".md5("{$size}-{$color}");
        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->display_name,
                'slug' => $product->slug,
                'price' => $product->effective_price,
                'image' => $product->primary_image_url,
                'quantity' => $quantity,
                'size' => $size,
                'color' => $color,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "“{$product->display_name}” added to your bespoke shopping bag.");
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        foreach ($request->quantities as $cartKey => $qty) {
            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] = max(1, (int) $qty);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    public function remove(string $key): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from your shopping bag.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $code = strtoupper(trim($request->code));
        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon) {
            return back()->with('error', 'Invalid promotion code.');
        }

        $cart = session()->get('cart', []);
        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);

        if (! $coupon->isValidFor($subtotal)) {
            return back()->with('error', "Coupon {$code} is not applicable for this order amount.");
        }

        session()->put('coupon_code', $code);

        return back()->with('success', "Coupon “{$code}” applied successfully!");
    }

    public function removeCoupon(): RedirectResponse
    {
        session()->forget(['coupon_code', 'coupon_discount']);

        return back()->with('success', 'Coupon removed.');
    }
}
