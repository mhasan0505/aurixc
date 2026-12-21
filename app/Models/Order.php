<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'city',
        'shipping_postal_code',
        'postal_code',
        'shipping_country',
        'subtotal',
        'shipping_fee',
        'shipping_cost',
        'discount_amount',
        'coupon_code',
        'total_amount',
        'grand_total',
        'payment_method',
        'payment_status',
        'status',
        'order_status',
        'transaction_id',
        'shurjopay_order_id',
        'bank_trx_id',
        'sp_code',
        'dgepay_unique_txn_id',
        'dgepay_txn_id',
        'dgepay_txn_number',
        'dgepay_payment_method',
        'payment_data',
        'order_notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'payment_data' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ZTS-'.date('Ymd').'-'.strtoupper(Str::random(5));
            }
            if (empty($order->total_amount) && ! empty($order->grand_total)) {
                $order->total_amount = $order->grand_total;
            } elseif (empty($order->grand_total) && ! empty($order->total_amount)) {
                $order->grand_total = $order->total_amount;
            }
            if (empty($order->status) && ! empty($order->order_status)) {
                $order->status = $order->order_status;
            } elseif (empty($order->order_status) && ! empty($order->status)) {
                $order->order_status = $order->status;
            }
            if (empty($order->shipping_city) && ! empty($order->city)) {
                $order->shipping_city = $order->city;
            }
            if (empty($order->shipping_fee) && ! empty($order->shipping_cost)) {
                $order->shipping_fee = $order->shipping_cost;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
