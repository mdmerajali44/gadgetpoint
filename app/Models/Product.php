<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'admin_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'brand_name',
        'model_number',
        'tags',
        'purchase_price',
        'regular_price',
        'sale_price',
        'stock_quantity',
        'low_stock_quantity',
        'stock_status',

        'image',
        'gallery_images',

        'short_description',
        'description',
        'color',
        'warranty',
        'return_policy',
        'weight',
        'dimensions',
        'material',
        'country_of_origin',
        'operating_system',
        'connectivity',
        'battery_capacity',
        'charging_time',
        'bluetooth_version',
        'power_source',
        'mobile_specifications',
        'additional_specifications',
        'video_link',
        'user_manual',
        'product_highlight',
        'status',
        'is_featured',
        'publish_type',
        'published_at',
        'seo_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'mobile_specifications' => 'array',
        'purchase_price' => 'decimal:2',
        'regular_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'low_stock_quantity' => 'integer',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'category_id'
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(
            Review::class,
            'product_id'
        );
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(
            Review::class,
            'product_id'
        )->where('is_approved', true);
    }
}
