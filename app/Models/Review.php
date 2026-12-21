<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'reviewer_name',
        'customer_name',
        'reviewer_email',
        'customer_email',
        'rating',
        'review',
        'comment',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_approved' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($review) {
            if (empty($review->reviewer_name) && ! empty($review->customer_name)) {
                $review->reviewer_name = $review->customer_name;
            } elseif (empty($review->customer_name) && ! empty($review->reviewer_name)) {
                $review->customer_name = $review->reviewer_name;
            }
            if (empty($review->reviewer_email) && ! empty($review->customer_email)) {
                $review->reviewer_email = $review->customer_email;
            } elseif (empty($review->customer_email) && ! empty($review->reviewer_email)) {
                $review->customer_email = $review->reviewer_email;
            }
            if (empty($review->review) && ! empty($review->comment)) {
                $review->review = $review->comment;
            } elseif (empty($review->comment) && ! empty($review->review)) {
                $review->comment = $review->review;
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
