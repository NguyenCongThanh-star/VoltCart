<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One item for sale. There are no variants: each configuration
 * (for example 8GB/256GB and 16GB/512GB) is a separate product.
 *
 * Prices are whole numbers in VND. To get the price a visitor should pay,
 * use App\Services\PricingService instead of reading the columns directly.
 */
class Product extends Model
{
    // Allowed values of the "status" column.
    public const STATUS_ACTIVE = 'active';   // shown in the shop
    public const STATUS_HIDDEN = 'hidden';   // kept for old orders, not shown in the shop

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'ram_gb',
        'storage_gb',
        'screen_size',
        'guest_price',
        'member_price',
        'stock',
        'description',
        'is_featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'guest_price' => 'integer',
            'member_price' => 'integer',
            'stock' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Lines of the specification table on the product page, in display order.
     */
    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('sort_order');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Order lines that contain this product. A product with order lines cannot be deleted.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Only products that customers may see.
     * Usage: Product::visible()->get()
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Shown and sold in the shop: the product is active and so is its category,
     * the same rule as scopeVisible() + ProductController (load "category" first for many products).
     */
    public function isVisible(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->category->is_active;
    }

    /** "512 GB", or "1 TB" for 1024. */
    public function storageLabel(): ?string
    {
        if (! $this->storage_gb) {
            return null;
        }

        return $this->storage_gb % 1024 === 0 ? ($this->storage_gb / 1024).' TB' : "{$this->storage_gb} GB";
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * URL of the image shown in lists and in the cart: the primary image,
     * otherwise the first one, or null if the product has no image.
     * Load the images first (->with('images')) to avoid one query per product.
     */
    public function primaryImageUrl(): ?string
    {
        $image = $this->images->firstWhere('is_primary', true) ?? $this->images->first();

        return $image ? asset('storage/'.$image->path) : null;
    }
}
