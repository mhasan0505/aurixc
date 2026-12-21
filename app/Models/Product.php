<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'title',
        'slug',
        'sku',
        'short_description',
        'description',
        'gender',
        'material',
        'fabric_details',
        'care_instructions',
        'price',
        'sale_price',
        'cost_price',
        'stock',
        'sizes',
        'colors',
        'featured_image',
        'is_featured',
        'is_trending',
        'is_new_arrival',
        'is_bestseller',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'stock' => 'integer',
            'sizes' => 'array',
            'colors' => 'array',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($product) {
            if (empty($product->name) && ! empty($product->title)) {
                $product->name = $product->title;
            } elseif (empty($product->title) && ! empty($product->name)) {
                $product->title = $product->name;
            }

            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name ?: $product->title ?: 'product');
            }
            if (empty($product->sku)) {
                $product->sku = 'AUX-'.strtoupper(Str::random(6));
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    protected function currentPrice(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->sale_price && $this->sale_price > 0 && $this->sale_price < $this->price)
                ? (float) $this->sale_price
                : (float) $this->price
        );
    }

    protected function effectivePrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->current_price
        );
    }

    protected function primaryImageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                $path = $this->featured_image ?: $this->images->first()?->image_path;

                if (! $path) {
                    return asset('product/product-01.jpg');
                }

                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                    return $path;
                }

                $cleanPath = ltrim($path, '/');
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

    protected function discountPercentage(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->sale_price && $this->sale_price > 0 && $this->sale_price < $this->price) {
                    return round((($this->price - $this->sale_price) / $this->price) * 100);
                }

                return 0;
            }
        );
    }

    protected function averageRating(): Attribute
    {
        return Attribute::make(
            get: fn () => round((float) ($this->reviews()->avg('rating') ?: 5.0), 1)
        );
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->title ?: $this->name ?: 'Aurixc Product';
    }
}
