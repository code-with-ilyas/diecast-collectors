<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'thumbnail_path',
        'alt_text',
        'sort_order',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // Relationship
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Accessor — full URL (bari image, detail page / lightbox ke liye)
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

    // Accessor — thumbnail URL (cards/lists ke liye; thumbnail file na ho to asal image)
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path && Storage::disk('public')->exists($this->thumbnail_path)) {
            return Storage::disk('public')->url($this->thumbnail_path);
        }

        return $this->url;
    }
}
