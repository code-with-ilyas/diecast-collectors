<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_name',
        'supplier_phone',
        'total_amount',
        'total_items',
        'notes',
        'purchase_date',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'total_items' => 'integer',
            'purchase_date' => 'date',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }
}