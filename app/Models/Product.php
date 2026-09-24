<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'base_price',
        'coupon_available',
        'coupon_amount',
        'advance_amount',
        'description',
        'status',
        'seo_title',
        'meta_description',
        'focus_keyword',
        'canonical_url',
        'og_image',
        'noindex',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'coupon_available' => 'boolean',
        'coupon_amount' => 'decimal:2',
        'advance_amount' => 'decimal:2',
        'noindex' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating(): float
    {
        $average = $this->reviews()
            ->where('status', 'approved')
            ->where('type', 'product_review')
            ->average('rating');

        return $average ? round((float) $average, 1) : 0.0;
    }
}
