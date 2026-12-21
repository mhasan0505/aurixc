<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected function imagePath(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (empty($value)) {
                    return asset('product/product-01.jpg');
                }

                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    return $value;
                }

                $cleanPath = ltrim($value, '/');
                if (preg_match('/\.(png|jpe?g)$/i', $cleanPath)) {
                    $webpCandidate = preg_replace('/\.(png|jpe?g)$/i', '.webp', $cleanPath);
                    if (file_exists(public_path($webpCandidate))) {
                        $cleanPath = $webpCandidate;
                    }
                }

                $segments = array_map('rawurlencode', explode('/', $cleanPath));

                return asset(implode('/', $segments));
            }
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image_path
        );
    }
}
