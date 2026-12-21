<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_loads_with_seeded_data(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('AURIXC');
        $response->assertSee('Fashion');
        $response->assertSee('Electronics');
        $response->assertSee('Crockeries');
        $response->assertSee('Cosmetics');
    }

    public function test_shop_catalog_and_filter_load(): void
    {
        $response = $this->get(route('shop.index'));
        $response->assertStatus(200);

        $category = Category::where('is_active', true)->first();
        $categoryResponse = $this->get(route('shop.index', ['category' => $category->slug]));
        $categoryResponse->assertStatus(200);
    }

    public function test_product_detail_page_loads(): void
    {
        $product = Product::active()->first();
        $response = $this->get(route('shop.show', $product->slug));
        $response->assertStatus(200);
        $response->assertSee($product->display_name);
    }

    public function test_cart_add_and_view(): void
    {
        $product = Product::active()->first();

        $response = $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'size' => $product->sizes[0] ?? 'M',
            'color' => $product->colors[0] ?? 'Default',
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        $cartResponse = $this->get(route('cart.index'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee($product->display_name);
    }

    public function test_checkout_cash_on_delivery(): void
    {
        $product = Product::active()->first();

        // Add to cart first
        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'size' => 'M',
            'color' => 'Gold',
        ]);

        $checkoutData = [
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '01711122233',
            'shipping_address' => 'House 42, Road 11, Banani',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1213',
            'payment_method' => 'cod',
            'terms_agreement' => '1',
        ];

        $response = $this->post(route('checkout.store'), $checkoutData);

        $order = Order::where('customer_email', 'jane@example.com')->first();
        $this->assertNotNull($order);
        $this->assertEquals('cod', $order->payment_method);
        $this->assertEquals('pending', $order->payment_status);

        $response->assertRedirect(route('checkout.success', $order->order_number));
    }

    public function test_checkout_requires_terms_agreement(): void
    {
        $product = Product::active()->first();

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'size' => 'M',
            'color' => 'Gold',
        ]);

        $checkoutData = [
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '01711122233',
            'shipping_address' => 'House 42, Road 11, Banani',
            'shipping_city' => 'Dhaka',
            'payment_method' => 'cod',
            // terms_agreement missing
        ];

        $response = $this->post(route('checkout.store'), $checkoutData);
        $response->assertSessionHasErrors('terms_agreement');
    }

    public function test_checkout_shurjopay_redirects_and_processes_callback(): void
    {
        $product = Product::active()->first();

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'size' => 'M',
            'color' => 'Black',
        ]);

        $checkoutData = [
            'customer_name' => 'Royal Client',
            'customer_email' => 'royal@example.com',
            'customer_phone' => '01811122233',
            'shipping_address' => 'Gulshan Avenue',
            'shipping_city' => 'Dhaka',
            'shipping_postal_code' => '1212',
            'payment_method' => 'shurjopay',
            'terms_agreement' => '1',
        ];

        $response = $this->post(route('checkout.store'), $checkoutData);

        $order = Order::where('customer_email', 'royal@example.com')->first();
        $this->assertNotNull($order);
        $this->assertEquals('shurjopay', $order->payment_method);

        // Redirects to shurjoPay initiate route
        $response->assertRedirect(route('payment.shurjopay.initiate', $order->order_number));

        // Mock shurjoPay HTTP endpoints
        Http::fake([
            '*/get_token' => Http::response([
                'token' => 'mock_token_abc123',
                'token_type' => 'Bearer',
                'sp_code' => 1000,
                'message' => 'Token generated successfully',
            ], 200),
            '*/secret-pay' => Http::response([
                'checkout_url' => 'https://sandbox.shurjopayment.com/pay/mock_token_abc123',
                'sp_order_id' => 'SP-TEST-9999',
            ], 200),
            '*/verification' => Http::response([
                [
                    'order_id' => 'SP-TEST-9999',
                    'customer_order_id' => $order->order_number,
                    'sp_code' => '1000',
                    'bank_status' => 'SUCCESS',
                    'transaction_status' => 'Completed',
                    'bank_trx_id' => 'BANK-TRX-777',
                    'method' => 'bkash',
                    'amount' => $order->total_amount,
                ],
            ], 200),
        ]);

        // Test initiate payment redirects to shurjoPay checkout page
        $initiateResponse = $this->get(route('payment.shurjopay.initiate', $order->order_number));
        $initiateResponse->assertRedirect('https://sandbox.shurjopayment.com/pay/mock_token_abc123');

        // Test callback verification via POST (external gateway webhook/redirect)
        $callbackResponse = $this->post(route('payment.shurjopay.callback'), [
            'order_id' => 'SP-TEST-9999',
        ]);

        $callbackResponse->assertRedirect(route('checkout.success', $order->order_number));

        // Assert order updated to paid
        $order->refresh();
        $this->assertEquals('paid', $order->payment_status);
        $this->assertEquals('processing', $order->status);
        $this->assertEquals('BANK-TRX-777', $order->transaction_id);
        $this->assertEquals('SP-TEST-9999', $order->shurjopay_order_id);
    }

    public function test_shurjopay_cancellation_restores_cart_and_stays_on_checkout(): void
    {
        $product = Product::active()->first();

        $this->post(route('cart.add'), [
            'product_id' => $product->id,
            'quantity' => 2,
            'size' => 'Standard',
            'color' => 'Default',
        ]);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Cancel Test User',
            'customer_email' => 'cancel@example.com',
            'customer_phone' => '01700000000',
            'shipping_address' => 'Road 1',
            'shipping_city' => 'Natore',
            'payment_method' => 'shurjopay',
            'terms_agreement' => '1',
        ]);

        $order = Order::where('customer_email', 'cancel@example.com')->first();
        $this->assertNotNull($order);
        $order->update(['shurjopay_order_id' => 'SP-CANCEL-123']);

        // Simulate external POST to cancel route from shurjoPay
        $cancelResponse = $this->post(route('payment.shurjopay.cancel'), [
            'order_id' => 'SP-CANCEL-123',
        ]);

        // Must redirect back to checkout with order parameter, NOT shop
        $cancelResponse->assertRedirect(route('checkout.index', ['order' => $order->order_number]));
        $cancelResponse->assertSessionHas('info');

        // Following the redirect to checkout should succeed and display items, NOT redirect to shop
        $checkoutResponse = $this->get(route('checkout.index', ['order' => $order->order_number]));
        $checkoutResponse->assertStatus(200);
        $checkoutResponse->assertSee($product->display_name);
    }

    public function test_admin_authentication_and_dashboard(): void
    {
        $admin = User::where('email', 'admin@aurixc.com')->first();
        $this->assertNotNull($admin);

        // Guest cannot access admin
        $guestResponse = $this->get(route('admin.dashboard'));
        $guestResponse->assertRedirect(route('admin.login'));

        // Login as admin
        $loginResponse = $this->post(route('admin.login.submit'), [
            'email' => 'admin@aurixc.com',
            'password' => 'Password123!',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        // Can access dashboard with all 4 department breakdowns
        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Admin Control Center');
        $dashboardResponse->assertSee('Departments Overview');
        $dashboardResponse->assertSee('Fashion');
        $dashboardResponse->assertSee('Electronics');
        $dashboardResponse->assertSee('Crockeries');
        $dashboardResponse->assertSee('Cosmetics');

        // Can create a new product via Admin CMS
        $fashionCategory = Category::where('slug', 'fashion')->first();
        $createProductResponse = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Aurixc Cashmere Scarf',
            'category_id' => $fashionCategory->id,
            'price' => 3200,
            'stock' => 12,
            'gender' => 'unisex',
            'is_active' => true,
        ]);
        $createProductResponse->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Aurixc Cashmere Scarf']);

        // Can access Store & shurjoPay settings
        $settingsResponse = $this->actingAs($admin)->get(route('admin.settings.index'));
        $settingsResponse->assertStatus(200);
        $settingsResponse->assertSee('shurjoPay Online Gateway');
        $settingsResponse->assertSee('Test Gateway Connection');
    }

    public function test_compliance_pages_and_policy_routes(): void
    {
        // 1. Return and Refund Policy
        $refundResponse = $this->get(route('page.refund'));
        $refundResponse->assertStatus(200);
        $refundResponse->assertSee('TRAD/DNCC/048291/2026');

        // 2. Terms and Conditions
        $termsResponse = $this->get(route('page.terms'));
        $termsResponse->assertStatus(200);
        $termsResponse->assertSee('Aurixc');
        $termsResponse->assertSee('TRAD/DNCC/048291/2026');

        // 3. Privacy Policy
        $privacyResponse = $this->get(route('page.privacy'));
        $privacyResponse->assertStatus(200);
        $privacyResponse->assertSee('TRAD/DNCC/048291/2026');

        // 4. About Us
        $aboutResponse = $this->get(route('page.about'));
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertSee('Aurixc');

        // 5. Contact Us
        $contactResponse = $this->get(route('page.contact'));
        $contactResponse->assertStatus(200);
        $contactResponse->assertSee('TRAD/DNCC/048291/2026');

        // 6. Home page footer checks
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('About Us');
        $homeResponse->assertSee('Terms and Conditions');
        $homeResponse->assertSee('Privacy Policy');
        $homeResponse->assertSee('TRAD/DNCC/048291/2026');
    }
}
