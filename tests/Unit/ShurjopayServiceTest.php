<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Services\ShurjopayService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShurjopayServiceTest extends TestCase
{
    public function test_authenticate_and_get_token(): void
    {
        Http::fake([
            '*/get_token' => Http::response([
                'token' => 'test_token_12345',
                'token_type' => 'Bearer',
                'sp_code' => 1000,
                'message' => 'Token generated successfully',
            ], 200),
        ]);

        $service = new ShurjopayService;
        $service->clearCachedToken();

        $auth = $service->authenticate();
        $this->assertTrue($auth['success']);
        $this->assertEquals('test_token_12345', $auth['token']);

        $token = $service->getToken();
        $this->assertEquals('test_token_12345', $token);
    }

    public function test_initiate_payment(): void
    {
        Http::fake([
            '*/get_token' => Http::response([
                'token' => 'test_token_12345',
                'sp_code' => 1000,
            ], 200),
            '*/secret-pay' => Http::response([
                'checkout_url' => 'https://engine.shurjopayment.com/pay/test_token_12345',
                'sp_order_id' => 'ZTP642b999',
            ], 200),
        ]);

        $service = new ShurjopayService;
        $service->clearCachedToken();

        $order = new Order([
            'order_number' => 'AFH-20260920-TEST',
            'customer_name' => 'Zahid Customer',
            'customer_email' => 'client@zahidtelecom.com',
            'customer_phone' => '01700000000',
            'total_amount' => 1500.00,
            'shipping_address' => 'Natore, Rajshahi',
            'shipping_city' => 'Natore',
        ]);
        $order->id = 1;

        $result = $service->initiatePayment($order);

        $this->assertEquals('success', $result['status']);
        $this->assertEquals('https://engine.shurjopayment.com/pay/test_token_12345', $result['checkout_url']);
        $this->assertEquals('ZTP642b999', $result['sp_order_id']);
    }

    public function test_verify_payment_success(): void
    {
        Http::fake([
            '*/get_token' => Http::response([
                'token' => 'test_token_12345',
            ], 200),
            '*/verification' => Http::response([
                [
                    'order_id' => 'ZTP642b999',
                    'customer_order_id' => 'AFH-20260920-TEST',
                    'sp_code' => '1000',
                    'bank_status' => 'SUCCESS',
                    'transaction_status' => 'Completed',
                    'bank_trx_id' => 'TRX-BKASH-888',
                    'method' => 'bkash',
                    'amount' => 1500,
                ],
            ], 200),
        ]);

        $service = new ShurjopayService;
        $service->clearCachedToken();

        $verification = $service->verifyPayment('ZTP642b999');

        $this->assertTrue($verification['success']);
        $this->assertEquals('1000', $verification['sp_code']);
        $this->assertEquals('SUCCESS', $verification['bank_status']);
        $this->assertEquals('TRX-BKASH-888', $verification['bank_trx_id']);
        $this->assertEquals('ZTP642b999', $verification['shurjopay_order_id']);
    }

    public function test_verify_payment_failed(): void
    {
        Http::fake([
            '*/get_token' => Http::response([
                'token' => 'test_token_12345',
            ], 200),
            '*/verification' => Http::response([
                [
                    'order_id' => 'ZTP642b999',
                    'sp_code' => '1001',
                    'bank_status' => 'FAILED',
                    'transaction_status' => 'Failed',
                ],
            ], 200),
        ]);

        $service = new ShurjopayService;
        $service->clearCachedToken();

        $verification = $service->verifyPayment('ZTP642b999');

        $this->assertFalse($verification['success']);
        $this->assertEquals('1001', $verification['sp_code']);
        $this->assertEquals('FAILED', $verification['bank_status']);
    }
}
