# Comprehensive Guide: shurjoPay Payment Gateway Implementation

> **Author / Standard**: ARTYX DIGITAL Engineering Standard  
> **Framework**: Laravel 11 / 12 (PHP 8.2+)  
> **API Version**: shurjoPay RESTful Engine API v2  
> **Status**: Production Ready & Hardened (Dual Sandbox & Live Support)

---

## Table of Contents
1. [Architecture Overview](#1-architecture-overview)
2. [Credentials & Portal Reference](#2-credentials--portal-reference)
3. [Configuration Hierarchy & Environment Setup](#3-configuration-hierarchy--environment-setup)
4. [Admin Dashboard: Merchant Management & Secure Settings](#4-admin-dashboard-merchant-management--secure-settings)
5. [Admin Dashboard: Transaction Processing & Live Re-verification](#5-admin-dashboard-transaction-processing--live-re-verification)
6. [Admin Dashboard: Search & Multi-Filter Transaction Lookup](#6-admin-dashboard-search--multi-filter-transaction-lookup)
7. [Database Schema: Orders & Payment Attempts](#7-database-schema-orders--payment-attempts)
8. [Service Layer Implementation (`ShurjoPayService.php`)](#8-service-layer-implementation-shurjopayservicephp)
9. [Controller Layer & Checkout Flow](#9-controller-layer--checkout-flow)
10. [Routing & Endpoint Security Architecture](#10-routing--endpoint-security-architecture)
11. [Automated Reconciliation & Background Jobs](#11-automated-reconciliation--background-jobs)
12. [Frontend Checkout UI & Branding](#12-frontend-checkout-ui--branding)
13. [shurjoPay Status Codes & Verification Response Format](#13-shurjopay-status-codes--verification-response-format)
14. [Replication Blueprint for Future Projects (Consistency Checklist)](#14-replication-blueprint-for-future-projects-consistency-checklist)

---

## 1. Architecture Overview

Rather than relying on outdated third-party packages, this architecture implements a **production-hardened, native Laravel REST client (`Illuminate\Support\Facades\Http`)** coupled with **token caching (`Cache`)**, **encrypted database settings (`Crypt::encryptString`)**, **independent payment attempt tracking (`payment_attempts`)**, **strict server-to-server verification (`bccomp` amount matching)**, and **automated background reconciliation**.

### Integration Workflow
```
[Customer]                [Storefront Backend]               [shurjoPay Engine]
    |                              |                                  |
    |--- 1. Selects shurjoPay ---->|                                  |
    |    & places order            |                                  |
    |                              |--- 2. POST /api/get_token ------>| (Cached ~8 mins)
    |                              |<-- 3. Returns Bearer Token ------|
    |                              |                                  |
    |                              | [Creates PaymentAttempt (Init)]  |
    |                              |--- 4. POST /api/secret-pay ----->|
    |                              |<-- 5. Returns checkout_url ------|
    |<-- 6. Redirects to Gateway --|       & sp_order_id              |
    |       (via Signed Route)     |                                  |
    |                                                                 |
    |=========== 7. Completes Payment (bKash / Card / MFS) ==========>|
    |                                                                 |
    |<========== 8. Browser Redirect with order_id ===================|
    |                                                                 |
    |--- 9. GET /payment/shurjopay/return?order_id={sp_order_id} ---->|
    |                              |                                  |
    |                              | [Acquires Row Lock: lockForUpdate]
    |                              |--- 10. POST /api/verification -->| (Server-to-Server)
    |                              |<-- 11. Returns [{ sp_code: 1000, |
    |                              |        bank_trx_id, amount, ...}]|
    |                              |                                  |
    |                              | [Validates Amount & Currency]    |
    |                              | [Updates PaymentAttempt: Paid]   |
    |                              | [Updates Order: Status = Paid]   |
    |<-- 12. Displays Success Page-|                                  |
```

### Production Security & Robustness Highlights
- **Zero Plaintext Secrets**: Passwords in database settings are encrypted using `Crypt::encryptString`. Live credentials default to `null` in configuration files to prevent accidental transactions.
- **Independent `PaymentAttempt` Auditing**: Every checkout redirect spawns an auditable attempt record with full request/response payloads, separating merchant retry references from final `bank_trx_id`.
- **Fraud Prevention**: Verifications enforce exact amount matching (`bccomp`), currency matching (`BDT`), and order identity verification before marking orders as paid.
- **Concurrency & Idempotency**: Status updates are wrapped in `DB::transaction` with pessimistic row locking (`lockForUpdate()`) and state guards (`isPaid()`).
- **Endpoint Protection**: Payment initiation is protected with Laravel Signed URLs (`URL::signedRoute`) and session validation. Gateway callbacks are exempted from CSRF in `bootstrap/app.php`.
- **401 Auto-Recovery**: The service transparently catches expired tokens, re-authenticates with `get_token`, and retries the request without failing the customer journey.
- **Automated Background Reconciliation**: A scheduled job polls orders left in `pending` state between 10 minutes and 48 hours old, reconciles completed payments, and automatically cancels and releases inventory for expired sessions (>48 hours).

---

## 2. Credentials & Portal Reference

> [!WARNING]
> **Credential Security Advisory**  
> Never commit live merchant passwords to version control or leave them in plaintext documentation. Always store live passwords in secure production `.env` files or enter them via the encrypted Admin Settings panel.

### Live Production Environment
- **Merchant Admin Portal**: [https://admin.shurjopayment.com](https://admin.shurjopayment.com)
- **Live API Engine Base URL**: `https://engine.shurjopayment.com`
- **Live Username**: `mainuddinvarietiesstore`
- **Live Password**: Stored in production `.env` as `SHURJOPAY_PASSWORD` (or Admin Panel)
- **Live Order Prefix**: `MVS`

### Sandbox Testing Environment
- **Sandbox Merchant Panel**: [https://sandbox.admin.shurjopayment.com](https://sandbox.admin.shurjopayment.com)
- **Sandbox Portal Login**: `sandbox@shurjopay.com` / `123456`
- **Sandbox API Base URL**: `https://sandbox.shurjopayment.com`
- **Sandbox Username**: `sp_sandbox`
- **Sandbox Password**: `pyyk97hu&6u6`
- **Sandbox Order Prefix**: `sp`

---

## 3. Configuration Hierarchy & Environment Setup

The system implements a **three-tier fallback architecture**:
1. **Tier 1 (Highest Priority)**: Database Settings (`Setting::get('shurjopay_...')`) configured via the Admin Panel.
2. **Tier 2 (Fallback)**: Laravel config file (`config/shurjopay.php`).
3. **Tier 3 (Base Defaults)**: `.env` environment variables.

### Configuration File: `config/shurjopay.php`
```php
<?php

return [
    'base_url' => env('SHURJOPAY_BASE_URL', 'https://sandbox.shurjopayment.com'),
    'username' => env('SHURJOPAY_USERNAME', 'sp_sandbox'),
    'password' => env('SHURJOPAY_PASSWORD', 'pyyk97hu&6u6'),
    'prefix' => env('SHURJOPAY_PREFIX', 'sp'),
    'sandbox' => env('SHURJOPAY_SANDBOX', true),
];
```

### Environment Variables (`.env`)
```dotenv
# shurjoPay Payment Gateway Configuration
# Default to sandbox: true for development and staging safety
SHURJOPAY_SANDBOX=true
SHURJOPAY_BASE_URL=https://sandbox.shurjopayment.com
SHURJOPAY_USERNAME=sp_sandbox
SHURJOPAY_PASSWORD="pyyk97hu&6u6"
SHURJOPAY_PREFIX=sp

# For Production Servers:
# SHURJOPAY_SANDBOX=false
# SHURJOPAY_BASE_URL=https://engine.shurjopayment.com
# SHURJOPAY_USERNAME=mainuddinvarietiesstore
# SHURJOPAY_PASSWORD="YOUR_ROTATED_LIVE_PASSWORD"
# SHURJOPAY_PREFIX=MVS
```

---

## 4. Admin Dashboard: Merchant Management & Secure Settings

The Merchant Management panel is located at **Admin > Settings (`/admin/settings`)**.

```
+-------------------------------------------------------------------------------+
| shurjoPay Gateway Settings                                                    |
| Manage API credentials, switch environments, and configure payment channels.   |
|-------------------------------------------------------------------------------|
| [X] Sandbox / Test Mode                                                       |
| When enabled, transactions run against the shurjoPay Sandbox simulator.       |
|                                                                               |
| Engine Base URL:                                                              |
| [ https://engine.shurjopayment.com                                          ] |
|                                                                               |
| Merchant API Username:                     Order ID Prefix:                   |
| [ mainuddinvarietiesstore                ] [ MVS                            ] |
|                                                                               |
| Merchant Secret Password:                                                     |
| [ ••••••••••••••••                       ] (Leave blank to keep unchanged)    |
|                                                                               |
|                                            [ Save All Settings & Credentials ]|
+-------------------------------------------------------------------------------+
```

### Database Persistence & Encryption (`settings` table)
| Database Key | Type | Description | Encryption |
|---|---|---|---|
| `shurjopay_sandbox` | string (`1` or `0`) | Test mode toggle | Plaintext |
| `shurjopay_base_url` | string | Engine Base URL | Plaintext |
| `shurjopay_username` | string | Merchant Username | Plaintext |
| `shurjopay_password` | string | Merchant Secret Key | **`Crypt::encryptString`** |
| `shurjopay_prefix` | string | Order Prefix String | Plaintext |

### Secure Setting Controller Handler (`SettingController.php`)
```php
public function update(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'shurjopay_sandbox' => 'nullable|in:0,1',
        'shurjopay_base_url' => 'nullable|url',
        'shurjopay_username' => 'nullable|string|max:100',
        'shurjopay_password' => 'nullable|string|max:255',
        'shurjopay_prefix' => 'nullable|string|max:20',
        // other general store settings...
    ]);

    $validated['shurjopay_sandbox'] = $request->has('shurjopay_sandbox') ? '1' : '0';

    // Encrypt password only if entered; prevent empty submission from wiping existing key
    if (! empty($validated['shurjopay_password'])) {
        $validated['shurjopay_password'] = Crypt::encryptString($validated['shurjopay_password']);
    } else {
        unset($validated['shurjopay_password']);
    }

    foreach ($validated as $key => $value) {
        $group = str_starts_with($key, 'shurjopay') ? 'shurjopay' : 'general';
        Setting::set($key, $value, $group);
    }

    return redirect()->route('admin.settings.index')
        ->with('success', 'Store and shurjoPay settings updated successfully.');
}
```

---

## 5. Admin Dashboard: Transaction Processing & Live Re-verification

When viewing any order at **Admin > Orders > Show (`/admin/orders/{id}`)**:

### Payment Card Details
- **Payment Method Badge**: Displays channel icon (e.g. `bKash`, `Nagad`, `Visa`, `Mastercard`).
- **Transaction Identifiers**: Displays both the Gateway Reference (`shurjopay_order_id`) and Bank Authorization ID (`bank_trx_id`).
- **Interactive Re-Verification Button**:
  Admins can click **Sync / Re-verify with shurjoPay** to execute an on-demand server-to-server verification check against shurjoPay.

```php
public function reverify(Order $order, ShurjoPayService $shurjoPayService): RedirectResponse
{
    $orderRef = $order->shurjopay_order_id;

    if (! $orderRef) {
        $latestAttempt = $order->paymentAttempts()->latest()->first();
        $orderRef = $latestAttempt?->sp_order_id ?? $latestAttempt?->merchant_order_id;
    }

    if (! $orderRef) {
        return back()->with('error', 'This order has no shurjoPay payment reference associated with it.');
    }

    return DB::transaction(function () use ($order, $orderRef, $shurjoPayService) {
        $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

        $result = $shurjoPayService->verifyPayment($orderRef, $lockedOrder);

        if ($result['is_paid'] ?? false) {
            $bankTrxId = $result['bank_trx_id'] ?: $orderRef;

            $lockedOrder->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'order_status' => 'processing',
                'transaction_id' => $bankTrxId,
                'bank_trx_id' => $bankTrxId,
                'sp_code' => (string) ($result['sp_code'] ?? '1000'),
                'shurjopay_payment_method' => $result['method'] ?? 'shurjoPay',
            ]);

            return back()->with('success', "Order verified as PAID via shurjoPay (Bank Trx: {$bankTrxId}).");
        }

        if ($result['is_pending'] ?? false) {
            return back()->with('info', "Payment status remains PENDING in shurjoPay engine (code: {$result['sp_code']}).");
        }

        return back()->with('error', "Payment is not marked as paid in shurjoPay. {$result['message']}");
    });
}
```

---

## 6. Admin Dashboard: Search & Multi-Filter Transaction Lookup

The orders index at **`/admin/orders`** includes unified search across 7 database fields:

```php
$query->where(function ($q) use ($search) {
    $q->where('order_number', 'like', "%{$search}%")
      ->orWhere('customer_name', 'like', "%{$search}%")
      ->orWhere('customer_email', 'like', "%{$search}%")
      ->orWhere('customer_phone', 'like', "%{$search}%")
      ->orWhere('shurjopay_order_id', 'like', "%{$search}%")
      ->orWhere('bank_trx_id', 'like', "%{$search}%")
      ->orWhere('transaction_id', 'like', "%{$search}%");
});
```

---

## 7. Database Schema: Orders & Payment Attempts

### `payment_attempts` Migration
```php
Schema::create('payment_attempts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->cascadeOnDelete();
    $table->string('gateway')->default('shurjopay');
    $table->string('merchant_order_id')->index();
    $table->string('sp_order_id')->nullable()->index();
    $table->string('bank_trx_id')->nullable()->index();
    $table->string('sp_code')->nullable();
    $table->decimal('amount', 12, 2);
    $table->string('currency', 10)->default('BDT');
    $table->string('status')->default('initiated'); // initiated, pending, paid, failed, cancelled
    $table->string('payment_method')->nullable();
    $table->json('request_payload')->nullable();
    $table->json('response_payload')->nullable();
    $table->timestamps();
});
```

### `orders` Migration Additions
```php
$table->string('shurjopay_order_id')->nullable()->index();
$table->string('bank_trx_id')->nullable()->index();
$table->string('sp_code', 10)->nullable();
$table->string('shurjopay_payment_method', 50)->nullable();
$table->json('payment_data')->nullable();
```

---

## 8. Service Layer Implementation (`ShurjoPayService.php`)

```php
namespace App\Services;

use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Models\Setting;
use Exception;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShurjoPayService
{
    protected string $baseUrl;
    protected string $username;
    protected string $password;
    protected string $prefix;
    protected bool $isSandbox;

    public function __construct()
    {
        $this->isSandbox = (bool) Setting::get('shurjopay_sandbox', config('shurjopay.sandbox', true));

        if ($this->isSandbox) {
            $rawUrl = (string) Setting::get('shurjopay_base_url', config('shurjopay.base_url', 'https://sandbox.shurjopayment.com'));
            $this->baseUrl = rtrim(preg_replace('/\/api\/?$/', '', trim($rawUrl)), '/');
            $this->username = (string) Setting::get('shurjopay_username', config('shurjopay.username', 'sp_sandbox'));
            $storedPassword = (string) Setting::get('shurjopay_password', config('shurjopay.password', 'pyyk97hu&6u6'));
            $this->password = $this->decryptIfEncrypted($storedPassword, 'pyyk97hu&6u6');
            $this->prefix = (string) Setting::get('shurjopay_prefix', config('shurjopay.prefix', 'sp'));
        } else {
            $rawUrl = (string) Setting::get('shurjopay_base_url', config('shurjopay.base_url', 'https://engine.shurjopayment.com'));
            $this->baseUrl = rtrim(preg_replace('/\/api\/?$/', '', trim($rawUrl)), '/');
            $this->username = (string) Setting::get('shurjopay_username', config('shurjopay.username', ''));
            $storedPassword = (string) Setting::get('shurjopay_password', config('shurjopay.password', ''));
            $this->password = $this->decryptIfEncrypted($storedPassword, '');
            $this->prefix = (string) Setting::get('shurjopay_prefix', config('shurjopay.prefix', 'MVS'));
        }
    }

    private function decryptIfEncrypted(string $value, string $default = ''): string
    {
        if (empty($value)) return $default;
        try {
            return Crypt::decryptString($value);
        } catch (Exception) {
            return $value;
        }
    }

    public function authenticate(bool $forceRefresh = false): array
    {
        if (empty($this->username) || empty($this->password)) {
            return ['status' => 'failed', 'message' => 'shurjoPay credentials are not configured.'];
        }

        $cacheKey = 'shurjopay_auth_data_' . md5($this->baseUrl . $this->username);

        if (! $forceRefresh && Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && ! empty($cached['token'])) return $cached;
        }

        try {
            $endpoint = "{$this->baseUrl}/api/get_token";
            $response = Http::acceptJson()->post($endpoint, [
                'username' => $this->username,
                'password' => $this->password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['token'] ?? null;
                $storeId = $data['store_id'] ?? null;
                $executeUrl = $data['execute_url'] ?? "{$this->baseUrl}/api/secret-pay";

                if ($token) {
                    $expiresIn = (int) ($data['expires_in'] ?? 600);
                    $authData = [
                        'status' => 'success',
                        'token' => $token,
                        'store_id' => $storeId,
                        'execute_url' => $executeUrl,
                    ];
                    Cache::put($cacheKey, $authData, now()->addSeconds(max(60, $expiresIn - 120)));
                    return $authData;
                }
            }

            return ['status' => 'failed', 'message' => $response->json('message') ?? 'Authentication failed.'];
        } catch (Exception $e) {
            return ['status' => 'failed', 'message' => $e->getMessage()];
        }
    }

    protected function postWithAuth(string $endpoint, array $payload, int $maxRetries = 1): ?Response
    {
        $auth = $this->authenticate();
        if (($auth['status'] ?? '') !== 'success' || empty($auth['token'])) return null;

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$auth['token']}",
            'Accept' => 'application/json',
        ])->post($endpoint, $payload);

        if ($response->status() === 401 && $maxRetries > 0) {
            $auth = $this->authenticate(forceRefresh: true);
            if ($auth['token'] ?? null) {
                return Http::withHeaders([
                    'Authorization' => "Bearer {$auth['token']}",
                    'Accept' => 'application/json',
                ])->post($endpoint, $payload);
            }
        }

        return $response;
    }

    public function initiatePayment(Order $order): array
    {
        $auth = $this->authenticate();
        if (($auth['status'] ?? '') !== 'success') {
            return ['status' => 'failed', 'message' => $auth['message'] ?? 'Authentication failed.'];
        }

        $cleanOrderNum = preg_replace('/[^A-Za-z0-9]/', '', $order->order_number);
        $merchantOrderId = $this->prefix . date('YmdHis') . substr($cleanOrderNum, -6);
        $amount = (float) ($order->total_amount ?: $order->grand_total);

        $payload = [
            'prefix' => $this->prefix,
            'token' => $auth['token'],
            'return_url' => route('payment.shurjopay.return'),
            'cancel_url' => route('payment.shurjopay.cancel'),
            'store_id' => $auth['store_id'] ?? null,
            'amount' => $amount,
            'order_id' => $merchantOrderId,
            'currency' => 'BDT',
            'customer_name' => $order->customer_name ?: 'Customer',
            'customer_address' => $order->shipping_address ?: 'Bangladesh',
            'customer_email' => $order->customer_email ?: 'order@muverities.com',
            'customer_phone' => $order->customer_phone ?: '01700000000',
            'customer_city' => $order->shipping_city ?: 'Dhaka',
            'client_ip' => request()->ip() ?: '127.0.0.1',
            'value1' => $order->order_number,
        ];

        $attempt = PaymentAttempt::create([
            'order_id' => $order->id,
            'gateway' => 'shurjopay',
            'merchant_order_id' => $merchantOrderId,
            'amount' => $amount,
            'currency' => 'BDT',
            'status' => 'initiated',
            'request_payload' => $payload,
        ]);

        try {
            $executeUrl = $auth['execute_url'] ?? "{$this->baseUrl}/api/secret-pay";
            $response = $this->postWithAuth($executeUrl, $payload);

            if ($response && $response->successful()) {
                $data = $response->json();
                $checkoutUrl = $data['checkout_url'] ?? null;
                $spOrderId = $data['sp_order_id'] ?? $merchantOrderId;

                if ($checkoutUrl) {
                    $attempt->update(['sp_order_id' => $spOrderId, 'status' => 'pending', 'response_payload' => $data]);
                    $order->update(['shurjopay_order_id' => $spOrderId]);

                    return [
                        'status' => 'success',
                        'checkout_url' => $checkoutUrl,
                        'sp_order_id' => $spOrderId,
                        'attempt_id' => $attempt->id,
                    ];
                }
            }

            $attempt->update(['status' => 'failed', 'response_payload' => $response?->json()]);
            return ['status' => 'failed', 'message' => 'Unable to generate checkout URL.'];
        } catch (Exception $e) {
            $attempt->update(['status' => 'failed', 'response_payload' => ['error' => $e->getMessage()]]);
            return ['status' => 'failed', 'message' => $e->getMessage()];
        }
    }

    public function verifyPayment(string $orderId, ?Order $order = null): array
    {
        $endpoint = "{$this->baseUrl}/api/verification";

        try {
            $response = $this->postWithAuth($endpoint, ['order_id' => $orderId]);

            if ($response && $response->successful()) {
                $payload = $response->json();
                $record = is_array($payload) && isset($payload[0]) ? $payload[0] : (is_array($payload) ? $payload : []);

                $spCode = (string) ($record['sp_code'] ?? '');
                $bankTrxId = $record['bank_trx_id'] ?? null;
                $paymentMethod = $record['method'] ?? 'shurjoPay';
                $verifiedAmount = (float) ($record['amount'] ?? 0);
                $currency = strtoupper($record['currency'] ?? 'BDT');

                $isCode1000 = ($spCode === '1000');
                $isPending = ($spCode === '1068');

                $amountMatches = true;
                $currencyMatches = ($currency === 'BDT');
                $orderIdMatches = true;

                if ($order) {
                    $expectedAmount = (float) ($order->total_amount ?: $order->grand_total);
                    $amountMatches = (bccomp(sprintf('%.2f', $verifiedAmount), sprintf('%.2f', $expectedAmount), 2) === 0);
                    $returnedOrderId = (string) ($record['order_id'] ?? '');
                    $orderIdMatches = ($returnedOrderId === $orderId || $returnedOrderId === $order->shurjopay_order_id);
                }

                $isPaid = $isCode1000 && $amountMatches && $currencyMatches && $orderIdMatches;

                PaymentAttempt::where('sp_order_id', $orderId)
                    ->orWhere('merchant_order_id', $orderId)
                    ->update([
                        'status' => $isPaid ? 'paid' : ($isPending ? 'pending' : 'failed'),
                        'bank_trx_id' => $bankTrxId,
                        'sp_code' => $spCode,
                        'payment_method' => $paymentMethod,
                        'response_payload' => $record,
                    ]);

                $message = $record['sp_message'] ?? '';
                if (! $amountMatches) {
                    $message = 'Fraud warning: Verified payment amount does not match order total.';
                } elseif (! $currencyMatches) {
                    $message = 'Payment currency mismatch.';
                }

                return [
                    'status' => 'success',
                    'is_paid' => $isPaid,
                    'is_pending' => $isPending,
                    'sp_code' => $spCode,
                    'bank_trx_id' => $bankTrxId,
                    'method' => $paymentMethod,
                    'amount' => $verifiedAmount,
                    'currency' => $currency,
                    'message' => $message ?: ($isPaid ? 'Payment verified successfully.' : ($isPending ? 'Payment is pending.' : 'Payment failed.')),
                    'data' => $record,
                ];
            }

            return ['status' => 'failed', 'is_paid' => false, 'is_pending' => false, 'message' => 'Verification failed from gateway.'];
        } catch (Exception $e) {
            return ['status' => 'failed', 'is_paid' => false, 'is_pending' => false, 'message' => $e->getMessage()];
        }
    }
}
```

---

## 9. Controller Layer & Checkout Flow

### Payment Return Handler (`PaymentController.php`)
```php
public function shurjoPayReturn(Request $request): RedirectResponse
{
    $orderId = $request->input('order_id') ?: $request->input('sp_order_id');

    if (! $orderId) {
        return redirect()->route('checkout.index')->with('error', 'Invalid payment return reference.');
    }

    $attempt = PaymentAttempt::where('sp_order_id', $orderId)
        ->orWhere('merchant_order_id', $orderId)
        ->latest()
        ->first();

    $order = $attempt?->order ?? Order::where('shurjopay_order_id', $orderId)->first();

    if (! $order) {
        return redirect()->route('home')->with('error', 'Order not found for returned payment reference.');
    }

    return DB::transaction(function () use ($order, $orderId) {
        $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

        if ($lockedOrder->isPaid()) {
            return redirect()->route('checkout.success', $lockedOrder->order_number)
                ->with('info', 'This order has already been paid.');
        }

        $verification = $this->shurjoPayService->verifyPayment($orderId, $lockedOrder);

        if ($verification['is_paid'] ?? false) {
            $bankTrxId = $verification['bank_trx_id'] ?: $orderId;

            $lockedOrder->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'order_status' => 'processing',
                'transaction_id' => $bankTrxId,
                'bank_trx_id' => $bankTrxId,
                'sp_code' => (string) ($verification['sp_code'] ?? '1000'),
                'shurjopay_payment_method' => $verification['method'] ?? 'shurjoPay',
            ]);

            return redirect()->route('checkout.success', $lockedOrder->order_number)
                ->with('success', 'Payment received via shurjoPay! Your order is being processed.');
        }

        if ($verification['is_pending'] ?? false) {
            return redirect()->route('checkout.track', [
                'order_number' => $lockedOrder->order_number,
                'contact_info' => $lockedOrder->customer_phone,
            ])->with('info', 'Your transaction is currently pending confirmation from the payment provider.');
        }

        // Definitive failure: release reserved stock
        $lockedOrder->update(['payment_status' => 'failed', 'sp_code' => (string) ($verification['sp_code'] ?? '')]);
        $lockedOrder->releaseInventory();

        return redirect()->route('checkout.index')
            ->with('error', "Payment was not successful ({$verification['message']}). You may retry checkout.");
    });
}
```

---

## 10. Routing & Endpoint Security Architecture

### CSRF Exemption (`bootstrap/app.php`)
shurjoPay may redirect via `POST` or `GET` from their domain. Ensure CSRF exclusion is configured:
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->validateCsrfTokens(except: [
        'payment/shurjopay/*',
    ]);
})
```

### Route Definitions (`routes/web.php`)
```php
Route::get('/payment/shurjopay/initiate/{order_number}', [PaymentController::class, 'initiateShurjoPay'])
    ->name('payment.shurjopay.initiate');

Route::match(['GET', 'POST'], '/payment/shurjopay/return', [PaymentController::class, 'shurjoPayReturn'])
    ->name('payment.shurjopay.return');

Route::match(['GET', 'POST'], '/payment/shurjopay/cancel', [PaymentController::class, 'shurjoPayCancel'])
    ->name('payment.shurjopay.cancel');
```

---

## 11. Automated Reconciliation & Background Jobs

To ensure orders are never left in limbo if a customer closes their browser during payment:

### Job: `app/Jobs/ReconcilePendingShurjoPayOrders.php`
- Targets orders created between 10 minutes and 48 hours ago that remain `pending`.
- Executes server-to-server `verifyPayment()`. If paid, marks order as `paid` and `processing`.
- If older than 48 hours and still unpaid, marks order as `cancelled` and calls `$order->releaseInventory()`.

### Scheduler (`routes/console.php`)
```php
use App\Jobs\ReconcilePendingShurjoPayOrders;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new ReconcilePendingShurjoPayOrders)->everyTenMinutes();
```

---

## 12. Frontend Checkout UI & Branding

The checkout page displays the official payment channel badges for maximum customer trust:

```html
<label class="relative flex flex-col p-4 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-600 transition">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <input type="radio" name="payment_method" value="shurjopay" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
            <span class="font-semibold text-slate-800">Online Payment / Mobile Banking / Cards</span>
        </div>
        <img src="{{ asset('payment_logo/shurjopay.png') }}" alt="shurjoPay" class="h-6 object-contain">
    </div>
    <!-- Visual Channel Logos -->
    <div class="mt-3 flex flex-wrap gap-1.5 items-center">
        <!-- bKash, Nagad, Rocket, Upay, CellFin, Visa, Mastercard logos -->
    </div>
</label>
```

---

## 13. shurjoPay Status Codes & Verification Response Format

### Standard `sp_code` Mapping
| `sp_code` | Meaning | Gateway State | Store Action |
|---|---|---|---|
| **`1000`** | **Transaction Successful** | Amount charged to customer | Verify amount/currency, mark Order `paid`, status `processing`, save `bank_trx_id` |
| **`1068`** | **Initiated / Pending** | Customer visited gateway but hasn't finalized | **Preserve `pending` state**; redirect to order tracking; do NOT mark failed! |
| **`1001`** | **Transaction Declined** | Declined by bank/MFS | Mark `failed`, release inventory, return to checkout |
| **`1002`** | **Transaction Cancelled** | Customer cancelled payment | Mark `cancelled`, release inventory, return to checkout |
| **`200`** | **Auth Success (HTTP)** | Valid Bearer token generated by `/api/get_token` | *Note: This is an HTTP/auth status, NOT a transaction status code.* |

---

## 14. Replication Blueprint for Future Projects (Consistency Checklist)

Follow these steps whenever bootstrapping a new e-commerce project with shurjoPay:

- [ ] **Step 1: Environment & Config Setup**
  - Add `config/shurjopay.php` defaulting `'sandbox' => env('SHURJOPAY_SANDBOX', true)`.
  - Exclude `payment/shurjopay/*` from CSRF in `bootstrap/app.php`.
- [ ] **Step 2: Database Migrations**
  - Create `payment_attempts` table (`order_id`, `merchant_order_id`, `sp_order_id`, `bank_trx_id`, `amount`, `currency`, `status`, payloads).
  - Add `shurjopay_order_id`, `bank_trx_id`, `sp_code`, `shurjopay_payment_method`, and `payment_data` to `orders`.
- [ ] **Step 3: Service Layer**
  - Implement `ShurjoPayService` with token caching, 401 auto-retry, `bccomp` amount matching, currency matching, and `Crypt::decryptString` support.
- [ ] **Step 4: Controller Layer & Signed URLs**
  - Implement `PaymentController` with `lockForUpdate()`, idempotency check (`isPaid()`), and inventory release on failure.
  - Generate signed routes in `CheckoutController` (`URL::signedRoute`).
- [ ] **Step 5: Admin Panel & Settings Encryption**
  - Implement `SettingController` encrypting passwords with `Crypt::encryptString`.
  - In `admin/orders/show`, add transaction details card, raw JSON inspector, and the **Sync / Re-verify with shurjoPay** button.
  - In `admin/orders/index`, add multi-field search and gateway filter.
- [ ] **Step 6: Background Reconciliation**
  - Register `ReconcilePendingShurjoPayOrders` scheduled every 10 minutes in `routes/console.php`.
- [ ] **Step 7: Frontend Visual Badges & Trust**
  - Add partner logos in `public/payment_logo/` (bKash, Nagad, Cards, etc.) and footer trust badges.
- [ ] **Step 8: Automated Tests**
  - Unit tests for token retrieval, caching, 401 retry, amount fraud rejection, and 1068 pending status.
  - Feature tests for signed routes, return callback, reverify admin action, and reconciliation jobs.

---

*Document maintained by ARTYX DIGITAL Engineering Standard. Updated for shurjoPay API v2.*
