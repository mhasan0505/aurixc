<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->text('shipping_address');
            $table->string('shipping_city')->nullable();
            $table->string('city')->nullable();
            $table->string('shipping_postal_code')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('shipping_country')->default('Bangladesh');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->decimal('grand_total', 12, 2)->nullable();
            $table->string('payment_method')->default('cod'); // cod, dgepay
            $table->string('payment_status')->default('pending'); // pending, paid, failed, refunded, cancelled
            $table->string('status')->default('pending'); // pending, processing, shipped, delivered, cancelled
            $table->string('order_status')->default('pending');
            $table->string('transaction_id')->nullable();
            $table->string('dgepay_txn_id')->nullable();
            $table->string('dgepay_unique_txn_id')->nullable();
            $table->string('dgepay_txn_number')->nullable();
            $table->string('dgepay_payment_method')->nullable();
            $table->json('payment_data')->nullable();
            $table->text('order_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
