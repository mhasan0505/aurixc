<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lookbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'season',
        'excerpt',
        'description',
        'content',
        'cover_image',
        'image_path',
        'gallery_images',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($lookbook) {
            if (empty($lookbook->slug)) {
                $lookbook->slug = Str::slug($lookbook->title);
            }
            if (empty($lookbook->cover_image) && ! empty($lookbook->image_path)) {
                $lookbook->cover_image = $lookbook->image_path;
            } elseif (empty($lookbook->image_path) && ! empty($lookbook->cover_image)) {
                $lookbook->image_path = $lookbook->cover_image;
            }
            if (empty($lookbook->description) && ! empty($lookbook->content)) {
                $lookbook->description = $lookbook->content;
            } elseif (empty($lookbook->content) && ! empty($lookbook->description)) {
                $lookbook->content = $lookbook->description;
            }
        });
    }

    public function getDisplayImageAttribute(): string
    {
        $raw = $this->cover_image ?: $this->image_path;
        $fallback = 'images/aurixc/hero-fashion-cosmetics.jpg';

        if (! $raw) {
            $raw = $fallback;
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $cleanPath = ltrim($raw, '/');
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
}
