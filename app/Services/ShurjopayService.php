<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShurjopayService
{
    protected string $environment;

    protected string $baseUrl;

    protected string $username;

    protected string $password;

    protected string $prefix;

    public function __construct()
    {
        $this->environment = Setting::get(
            'shurjopay_environment',
            config('services.shurjopay.environment', 'sandbox')
        );

        $defaultUrl = $this->environment === 'live' || $this->environment === 'production'
            ? 'https://engine.shurjopayment.com/api'
            : 'https://sandbox.shurjopayment.com/api';

        $this->baseUrl = rtrim(
            Setting::get('shurjopay_server_url', config('services.shurjopay.server_url', $defaultUrl)),
            '/'
        );

        $this->username = Setting::get(
            'shurjopay_username',
            config('services.shurjopay.username', 'sp_sandbox')
        );

        $this->password = Setting::get(
            'shurjopay_password',
            config('services.shurjopay.password', 'pyyk97hu&6u6')
        );

        $this->prefix = Setting::get(
            'shurjopay_prefix',
            config('services.shurjopay.prefix', 'SP')
        );
    }

    public function getEnvironment(): string
    {
        return $this->environment;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Authenticate and retrieve token directly from shurjoPay.
     */
    public function authenticate(): array
    {
        try {
            $response = Http::timeout(20)->post("{$this->baseUrl}/get_token", [
                'username' => $this->username,
                'password' => $this->password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (! empty($data['token'])) {
                    return [
                        'success' => true,
                        'token' => $data['token'],
                        'sp_code' => $data['sp_code'] ?? 1000,
                        'message' => $data['message'] ?? 'Authentication successful',
                        'data' => $data,
                    ];
                }
            }

            Log::error('shurjoPay authentication failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Failed to authenticate with shurjoPay. Please check credentials.',
                'response' => $response->body(),
            ];
        } catch (Exception $e) {
            Log::error('shurjoPay authentication exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => 'Network error connecting to shurjoPay: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Retrieve cached auth data or request a fresh token and store ID.
     */
    public function getAuthData(): ?array
    {
        $cacheKey = 'shurjopay_auth_'.md5($this->baseUrl.$this->username);

        return Cache::remember($cacheKey, now()->addMinutes(8), function () {
            $auth = $this->authenticate();

            return $auth['success'] ? $auth['data'] : null;
        });
    }

    /**
     * Retrieve cached token or request a fresh token.
     */
    public function getToken(): ?string
    {
        $authData = $this->getAuthData();

        return $authData['token'] ?? null;
    }

    /**
     * Retrieve merchant numeric store_id from auth response.
     */
    public function getStoreId(): int
    {
        $authData = $this->getAuthData();

        if (isset($authData['store_id']) && is_numeric($authData['store_id'])) {
            return (int) $authData['store_id'];
        }

        return (int) Setting::get('shurjopay_store_id', 1900);
    }

    /**
     * Test credentials against shurjoPay API.
     */
    public function testConnection(): array
    {
        $this->clearCachedToken();
        $auth = $this->authenticate();

        if ($auth['success']) {
            $storeId = $auth['data']['store_id'] ?? null;
            if ($storeId) {
                Setting::set('shurjopay_store_id', (string) $storeId, 'shurjopay');
            }

            return [
                'success' => true,
                'message' => 'Connected successfully! shurjoPay authenticated your credentials (Store ID: #'.$storeId.').',
                'environment' => $this->environment,
                'baseUrl' => $this->baseUrl,
                'storeId' => $storeId,
            ];
        }

        return [
            'success' => false,
            'message' => $auth['message'] ?? 'Authentication failed. Please verify username and password.',
            'environment' => $this->environment,
            'baseUrl' => $this->baseUrl,
        ];
    }

    public function clearCachedToken(): void
    {
        $cacheKey = 'shurjopay_auth_'.md5($this->baseUrl.$this->username);
        Cache::forget($cacheKey);
        Cache::forget('shurjopay_token_'.md5($this->baseUrl.$this->username));
    }

    /**
     * Initiate payment for an order via /secret-pay.
     */
    public function initiatePayment(Order $order): array
    {
        $authData = $this->getAuthData();
        $token = $authData['token'] ?? null;
        $storeId = $this->getStoreId();

        if (! $token) {
            $auth = $this->authenticate();
            $authMsg = $auth['message'] ?? 'Please check merchant credentials in Settings.';
            if ($this->environment === 'sandbox' && $this->username === 'zahidtelecomandphotocopy') {
                $authMsg = "Your username 'zahidtelecomandphotocopy' is a live merchant account, but gateway is set to Sandbox. Please switch to Live Production or use Demo credentials (sp_sandbox / pyyk97hu&6u6).";
            }

            return [
                'status' => 'failed',
                'message' => 'Could not acquire authentication token from shurjoPay: '.$authMsg,
            ];
        }

        $returnUrl = url('/payment/shurjopay/callback');
        $cancelUrl = url('/payment/shurjopay/cancel');

        $clientIp = request()->ip() ?: '127.0.0.1';
        if ($clientIp === '::1') {
            $clientIp = '127.0.0.1';
        }

        $payload = [
            'token' => $token,
            'prefix' => $this->prefix,
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'store_id' => $storeId,
            'amount' => (float) $order->total_amount,
            'order_id' => $order->order_number,
            'currency' => 'BDT',
            'customer_name' => $order->customer_name,
            'customer_address' => $order->shipping_address ?: 'Kazipur Diyar, Noldanga, Nator',
            'customer_email' => $order->customer_email ?: 'support@zahidtelecom.com',
            'customer_phone' => $order->customer_phone,
            'customer_city' => $order->shipping_city ?: 'Nator',
            'customer_post_code' => $order->shipping_postal_code ?: '6400',
            'client_ip' => $clientIp,
            'value1' => (string) $order->id,
            'value2' => $order->order_number,
        ];

        try {
            $response = Http::timeout(30)
                ->withToken($token)
                ->post("{$this->baseUrl}/secret-pay", $payload);

            if ($response->successful()) {
                $data = $response->json();
                $checkoutUrl = $data['checkout_url'] ?? null;

                if ($checkoutUrl) {
                    return [
                        'status' => 'success',
                        'checkout_url' => $checkoutUrl,
                        'sp_order_id' => $data['sp_order_id'] ?? null,
                        'raw' => $data,
                    ];
                }
            }

            Log::error('shurjoPay secret-pay failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return [
                'status' => 'failed',
                'message' => $response->json('message') ?? 'Unable to generate shurjoPay payment session.',
            ];
        } catch (Exception $e) {
            Log::error('shurjoPay secret-pay exception', ['error' => $e->getMessage()]);

            return [
                'status' => 'failed',
                'message' => 'Error initiating payment: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Verify payment status using shurjoPay order_id via /verification.
     */
    public function verifyPayment(string $spOrderId): array
    {
        $token = $this->getToken();
        if (! $token) {
            return [
                'success' => false,
                'message' => 'Unable to obtain shurjoPay authentication token for verification.',
            ];
        }

        try {
            $response = Http::timeout(25)
                ->withToken($token)
                ->post("{$this->baseUrl}/verification", [
                    'order_id' => $spOrderId,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                // shurjoPay returns either an array of objects or an associative object
                $first = is_array($data) && isset($data[0]) ? $data[0] : $data;

                $spCode = (string) ($first['sp_code'] ?? '');
                $bankStatus = strtoupper((string) ($first['bank_status'] ?? ''));
                $transactionStatus = strtolower((string) ($first['transaction_status'] ?? ''));

                // Success condition: sp_code == 1000 and bank_status == SUCCESS
                $isSuccess = ($spCode === '1000' && ($bankStatus === 'SUCCESS' || $transactionStatus === 'completed'));

                return [
                    'success' => $isSuccess,
                    'sp_code' => $spCode,
                    'bank_status' => $bankStatus,
                    'bank_trx_id' => $first['bank_trx_id'] ?? null,
                    'shurjopay_order_id' => $first['order_id'] ?? $spOrderId,
                    'customer_order_id' => $first['customer_order_id'] ?? ($first['value2'] ?? null),
                    'payment_method' => $first['method'] ?? 'shurjoPay',
                    'amount' => $first['amount'] ?? null,
                    'raw' => $first,
                ];
            }

            Log::error('shurjoPay verification failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Verification failed from shurjoPay: '.$response->body(),
            ];
        } catch (Exception $e) {
            Log::error('shurjoPay verification exception', ['error' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => 'Verification connection error: '.$e->getMessage(),
            ];
        }
    }
}
