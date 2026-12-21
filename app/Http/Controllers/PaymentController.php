<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ShurjopayService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(protected ShurjopayService $shurjopayService) {}

    /**
     * Initiate payment redirect to shurjoPay.
     */
    public function initiateShurjopay(string $orderNumber): RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($order->isPaid()) {
            return redirect()->route('checkout.success', $order->order_number)
                ->with('info', 'This order has already been paid.');
        }

        $result = $this->shurjopayService->initiatePayment($order);

        if (($result['status'] ?? '') === 'success' && ! empty($result['checkout_url'])) {
            if (! empty($result['sp_order_id'])) {
                $order->update([
                    'shurjopay_order_id' => $result['sp_order_id'],
                ]);
            }

            return redirect()->away($result['checkout_url']);
        }

        $errorMsg = $result['message'] ?? 'Unable to initiate shurjoPay payment gateway. Please verify your credentials or select Cash on Delivery.';

        $this->restoreCartFromOrder($order);

        return redirect()->route('checkout.index', ['order' => $order->order_number])->with('error', $errorMsg);
    }

    /**
     * Handle return / callback from shurjoPay after payment attempt.
     */
    public function shurjopayCallback(Request $request): RedirectResponse
    {
        $spOrderId = $request->input('order_id') ?? $request->query('order_id');

        if (! $spOrderId) {
            Log::error('shurjoPay callback missing order_id', $request->all());

            return redirect()->route('home')->with('error', 'Invalid or missing payment reference received.');
        }

        try {
            $verification = $this->shurjopayService->verifyPayment($spOrderId);

            $orderNumber = $verification['customer_order_id'] ?? null;
            $order = null;

            if ($orderNumber) {
                $order = Order::with('items.product')->where('order_number', $orderNumber)->first();
            }

            if (! $order) {
                $order = Order::with('items.product')->where('shurjopay_order_id', $spOrderId)->first();
            }

            if (! $order) {
                Log::error('Order not found for shurjoPay verification', [
                    'sp_order_id' => $spOrderId,
                    'verification' => $verification,
                ]);

                return redirect()->route('home')->with('error', 'Order reference not found for the payment.');
            }

            if ($verification['success']) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                    'order_status' => 'processing',
                    'transaction_id' => $verification['bank_trx_id'] ?: $verification['shurjopay_order_id'],
                    'shurjopay_order_id' => $verification['shurjopay_order_id'],
                    'bank_trx_id' => $verification['bank_trx_id'],
                    'sp_code' => $verification['sp_code'],
                    'payment_data' => $verification['raw'],
                ]);

                // Clear cart and pending references
                session()->forget(['cart', 'coupon_code', 'coupon_discount', 'pending_order_number']);

                return redirect()->route('checkout.success', $order->order_number)
                    ->with('success', 'Payment successfully received via shurjoPay! Your order is being processed.');
            }

            // Payment was not successful
            $order->update([
                'payment_status' => 'failed',
                'payment_data' => $verification['raw'] ?? ['order_id' => $spOrderId],
            ]);

            $statusText = $verification['bank_status'] ?? 'Failed';
            $this->restoreCartFromOrder($order);

            return redirect()->route('checkout.index', ['order' => $order->order_number])
                ->with('error', "Payment was not successful ({$statusText}). You may try again or choose Cash on Delivery.");

        } catch (Exception $e) {
            Log::error('shurjoPay callback exception', ['exception' => $e->getMessage()]);

            return redirect()->route('home')->with('error', 'An error occurred while verifying your payment.');
        }
    }

    /**
     * Handle payment cancellation by customer on shurjoPay checkout page.
     */
    public function shurjopayCancel(Request $request): RedirectResponse
    {
        $spOrderId = $request->input('order_id') ?? $request->query('order_id');
        $order = null;

        if ($spOrderId) {
            $order = Order::with('items.product')->where('shurjopay_order_id', $spOrderId)->first();
            if (! $order) {
                $order = Order::with('items.product')->where('order_number', $spOrderId)->first();
            }
            if ($order && $order->payment_status === 'pending') {
                $order->update(['payment_status' => 'cancelled']);
            }
        }

        if (! $order && session()->has('pending_order_number')) {
            $order = Order::with('items.product')->where('order_number', session()->get('pending_order_number'))->first();
        }

        if ($order) {
            $this->restoreCartFromOrder($order);

            return redirect()->route('checkout.index', ['order' => $order->order_number])
                ->with('info', 'Payment was cancelled. You can retry checkout anytime.');
        }

        return redirect()->route('cart.index')
            ->with('info', 'Payment was cancelled. You can retry checkout anytime.');
    }

    /**
     * Reconstitute shopping cart in session from an existing order.
     */
    protected function restoreCartFromOrder(Order $order): void
    {
        if (empty(session()->get('cart')) && $order->items->isNotEmpty()) {
            $restoredCart = [];
            foreach ($order->items as $item) {
                $cartKey = "{$item->product_id}-".md5("{$item->size}-{$item->color}");
                $restoredCart[$cartKey] = [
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
            session()->put('cart', $restoredCart);
        }

        session()->put('pending_order_number', $order->order_number);
    }
}
