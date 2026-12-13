<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'description', 'badge_text', 'accent_color',
        'starts_at', 'ends_at', 'is_active', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($offer) {
            if (empty($offer->slug)) {
                $offer->slug = Str::slug($offer->title) . '-' . Str::lower(Str::random(5));
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(OfferItem::class)->orderBy('sort_order');
    }

    public function availableItems(): HasMany
    {
        return $this->hasMany(OfferItem::class)->where('is_sold', false)->orderBy('sort_order');
    }

    public function soldItems(): HasMany
    {
        return $this->hasMany(OfferItem::class)->where('is_sold', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('created_at');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getIsLiveAttribute(): bool
    {
        if (!$this->is_active) return false;
        if ($this->starts_at && $this->starts_at->isFuture()) return false;
        if ($this->ends_at && $this->ends_at->isPast()) return false;
        return true;
    }

    public function getAvailableCountAttribute(): int
    {
        return $this->items()->where('is_sold', false)->count();
    }

    public function getSoldCountAttribute(): int
    {
        return $this->items()->where('is_sold', true)->count();
    }

    public function getStatusLabelAttribute(): string
    {
        if (!$this->is_active) return 'Inactive';
        if ($this->starts_at && $this->starts_at->isFuture()) return 'Scheduled';
        if ($this->ends_at && $this->ends_at->isPast()) return 'Ended';
        if ($this->available_count === 0 && $this->items()->exists()) return 'Sold Out';
        return 'Live';
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status_label) {
            'Live' => 'emerald',
            'Scheduled' => 'amber',
            'Sold Out' => 'red',
            default => 'slate',
        };
    }
}