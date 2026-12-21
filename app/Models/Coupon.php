<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_spend',
        'max_discount',
        'usage_limit',
        'max_uses',
        'used_count',
        'uses_count',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_spend' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'usage_limit' => 'integer',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'uses_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($coupon) {
            if ($coupon->usage_limit === null && $coupon->max_uses !== null) {
                $coupon->usage_limit = $coupon->max_uses;
            } elseif ($coupon->max_uses === null && $coupon->usage_limit !== null) {
                $coupon->max_uses = $coupon->usage_limit;
            }
            if ($coupon->used_count === 0 && $coupon->uses_count > 0) {
                $coupon->used_count = $coupon->uses_count;
            } elseif ($coupon->uses_count === 0 && $coupon->used_count > 0) {
                $coupon->uses_count = $coupon->used_count;
            }
        });
    }

    public function isValidFor(float $subtotal): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        $limit = $this->usage_limit ?? $this->max_uses;
        $count = $this->used_count ?: $this->uses_count;
        if ($limit !== null && $count >= $limit) {
            return false;
        }

        if ($this->min_spend !== null && $subtotal < $this->min_spend) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->isValidFor($subtotal)) {
            return 0.0;
        }

        if ($this->type === 'percent') {
            $discount = ($subtotal * $this->value) / 100.0;
            if ($this->max_discount !== null && $discount > $this->max_discount) {
                return (float) $this->max_discount;
            }

            return round($discount, 2);
        }

        return min((float) $this->value, $subtotal);
    }
}
