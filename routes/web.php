<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LookbookController as AdminLookbookController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LookbookController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('shop.show');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

// Checkout & Orders
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/order/track', [CheckoutController::class, 'track'])->name('checkout.track');

// shurjoPay Payment Gateway Routes
Route::get('/payment/shurjopay/initiate/{orderNumber}', [PaymentController::class, 'initiateShurjopay'])->name('payment.shurjopay.initiate');
Route::match(['get', 'post'], '/payment/shurjopay/callback', [PaymentController::class, 'shurjopayCallback'])->name('payment.shurjopay.callback');
Route::match(['get', 'post'], '/payment/shurjopay/cancel', [PaymentController::class, 'shurjopayCancel'])->name('payment.shurjopay.cancel');

// Lookbooks & Pages
Route::get('/lookbooks', [LookbookController::class, 'index'])->name('lookbook.index');
Route::get('/lookbooks/{slug}', [LookbookController::class, 'show'])->name('lookbook.show');
Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('page.contact.submit');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('page.terms');
Route::get('/return-and-refund-policy', [PageController::class, 'refund'])->name('page.refund');

// Customer Auth & Account
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    Route::get('/account', [CustomerAuthController::class, 'dashboard'])->name('account.dashboard');
});

/*
|--------------------------------------------------------------------------
| Custom CMS Admin Routes (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->as('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Products & Categories
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);

        // Orders
        Route::resource('orders', OrderController::class)->only(['index', 'show']);
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        // Content & Marketing
        Route::resource('banners', BannerController::class);
        Route::resource('lookbooks', AdminLookbookController::class);
        Route::resource('coupons', CouponController::class);
        Route::resource('customers', CustomerController::class)->only(['index', 'show']);

        // Settings (Store info & shurjoPay Gateway)
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/shurjopay/test', [SettingController::class, 'testShurjopayConnection'])->name('settings.shurjopay.test');
    });
});
