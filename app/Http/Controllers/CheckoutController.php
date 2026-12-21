<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            $orderNumber = $request->query('order') ?? session()->get('pending_order_number');
            if ($orderNumber) {
                $order = Order::with('items')->where('order_number', $orderNumber)->first();
                if ($order && $order->items->isNotEmpty()) {
                    $cart = [];
                    foreach ($order->items as $item) {
                        $cartKey = "{$item->product_id}-".md5("{$item->size}-{$item->color}");
                        $cart[$cartKey] = [
                            'product_id' => $item->product_id,
                            'name' => $item->product_name,
                            'slug' => $item->product?->slug ?? '',
                            'price' => (float) $item->price,
                            'image' => $item->product_image,
                            'quantity' => (int) $item->quantity,
                            'size' => $item->size,
                            'color' => $item->color,
                        ];
                    }
                    session()->put('cart', $cart);
                }
            }
        }

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('info', 'Your shopping bag is empty.');
        }

        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $couponCode = session()->get('coupon_code');
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValidFor($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 6000);
        $shippingFee = ($subtotal >= $freeShippingThreshold) ? 0 : (float) Setting::get('shipping_cost_standard', 120);
        $total = max(0, $subtotal - $discount + $shippingFee);

        $user = Auth::user();

        return view('front.checkout.index', compact('cart', 'subtotal', 'discount', 'shippingFee', 'total', 'user', 'couponCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_postal_code' => 'nullable|string|max:20',
            'order_notes' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cod,shurjopay',
            'terms_agreement' => 'accepted',
        ], [
            'terms_agreement.accepted' => 'Please confirm that you have read and agreed to our Terms & Conditions, Privacy Policy, and Return & Refund Policy.',
        ]);

        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $couponCode = session()->get('coupon_code');
        $discount = 0;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValidFor($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
                $coupon->increment('uses_count');
            }
        }

        $freeShippingThreshold = (float) Setting::get('free_shipping_threshold', 6000);
        $shippingFee = ($subtotal >= $freeShippingThreshold) ? 0 : (float) Setting::get('shipping_cost_standard', 120);
        $total = max(0, $subtotal - $discount + $shippingFee);

        $order = DB::transaction(function () use ($validated, $cart, $subtotal, $shippingFee, $discount, $couponCode, $total) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'city' => $validated['shipping_city'],
                'shipping_postal_code' => $validated['shipping_postal_code'] ?? null,
                'postal_code' => $validated['shipping_postal_code'] ?? null,
                'shipping_country' => 'Bangladesh',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'shipping_cost' => $shippingFee,
                'discount_amount' => $discount,
                'coupon_code' => $couponCode,
                'total_amount' => $total,
                'grand_total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'order_status' => 'pending',
                'order_notes' => $validated['order_notes'] ?? null,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['name'],
                    'product_image' => $item['image'] ?? null,
                    'size' => $item['size'] ?? null,
                    'color' => $item['color'] ?? null,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        session()->put('pending_order_number', $order->order_number);

        if ($order->payment_method === 'shurjopay') {
            return redirect()->route('payment.shurjopay.initiate', $order->order_number);
        }

        // Clear cart for Cash on Delivery orders
        session()->forget(['cart', 'coupon_code', 'coupon_discount', 'pending_order_number']);

        return redirect()->route('checkout.success', $order->order_number)->with('success', 'Your order has been placed successfully!');
    }

    public function success(string $orderNumber): View
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('front.checkout.success', compact('order'));
    }

    public function track(Request $request): View
    {
        $order = null;
        if ($request->filled('order_number')) {
            $orderNumber = trim($request->query('order_number'));
            $phone = trim($request->query('phone'));

            $query = Order::with('items')->where('order_number', $orderNumber);
            if (! empty($phone)) {
                $query->where('customer_phone', 'like', "%{$phone}%");
            }
            $order = $query->first();
        }

        return view('front.checkout.track', compact('order'));
    }
}
