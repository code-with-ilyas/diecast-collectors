<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * Product condition values (prompt ke mutabiq).
     * Second-hand business mein condition sab se ahem hai —
     * har card aur product page par wazeh dikhni chahiye.
     */
    public const CONDITIONS = [
        'new' => 'New',
        'used' => 'Used',
        'loose' => 'Loose',
        'carded' => 'Carded',
    ];

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'description',
        'series',
        'scale',
        'condition',
        'cost_price',
        'selling_price',
        'discount_price',
        'stock_quantity',
        'status',
        'is_featured',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_featured' => 'boolean',
            'view_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Auto-generate slug & SKU on create
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sku)) {
                $product->sku = 'HW-' . strtoupper(Str::random(8));
            }
            // Auto-sold if stock 0 on create
            if ($product->stock_quantity <= 0 && empty($product->status)) {
                $product->status = 'sold';
            }
        });

        // Auto-sold when updating — stock 0 → status sold
        static::updating(function ($product) {
            if ($product->stock_quantity <= 0 && $product->status === 'available') {
                $product->status = 'sold';
            }
            // Auto-available when stock > 0 and status sold (unless manually set)
            if ($product->stock_quantity > 0 && $product->status === 'sold' && $product->isDirty('stock_quantity')) {
                $product->status = 'available';
            }
        });
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * Dikhane ke liye image: primary image, warna pehli image.
     * Primary set na ho tab bhi asal photo dikhti hai, khaali icon nahi.
     */
    public function getDisplayImageAttribute(): ?ProductImage
    {
        return $this->primaryImage ?? $this->images->first();
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('status', 'available');
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Accessors
    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->condition] ?? ucfirst((string) $this->condition);
    }

    public function getBrandNameAttribute(): ?string
    {
        return $this->brand?->name;
    }

    public function getFinalPriceAttribute(): float
    {
        return $this->discount_price ?? $this->selling_price;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discount_price !== null && $this->discount_price < $this->selling_price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if (!$this->has_discount) {
            return 0;
        }
        return round((($this->selling_price - $this->discount_price) / $this->selling_price) * 100);
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->status === 'available' && $this->stock_quantity > 0;
    }

    public function getIsSoldAttribute(): bool
    {
        return $this->status === 'sold' || $this->stock_quantity <= 0;
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    public function getReviewCountAttribute(): int
    {
        return $this->approvedReviews()->count();
    }
}
