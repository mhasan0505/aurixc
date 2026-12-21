<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shurjopay_order_id')->nullable()->after('transaction_id');
            $table->string('bank_trx_id')->nullable()->after('shurjopay_order_id');
            $table->string('sp_code')->nullable()->after('bank_trx_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shurjopay_order_id', 'bank_trx_id', 'sp_code']);
        });
    }
};
