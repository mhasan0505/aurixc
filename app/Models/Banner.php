<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'tag',
        'button_text',
        'button_url',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected function imagePath(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                $fallback = 'images/aurixc/hero-main.jpg';

                if (empty($value)) {
                    $value = $fallback;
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

                if (! file_exists(public_path($cleanPath))) {
                    $cleanPath = $fallback;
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

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
