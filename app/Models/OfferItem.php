<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id', 'product_id', 'offer_price', 'original_price',
        'is_sold', 'sold_at', 'sale_item_id', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'offer_price' => 'decimal:2',
            'original_price' => 'decimal:2',
            'is_sold' => 'boolean',
            'sold_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function getDiscountPercentageAttribute(): int
    {
        if ($this->original_price <= 0) return 0;
        return (int) round((($this->original_price - $this->offer_price) / $this->original_price) * 100);
    }

    public function getSavingsAttribute(): float
    {
        return max(0, (float) $this->original_price - (float) $this->offer_price);
    }
}