<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['product_variant_id', 'quantity', 'low_stock_threshold'];

    public function productVariant() { return $this->belongsTo(ProductVariant::class); }
    public function stockMovements() { return $this->hasMany(StockMovement::class); }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->low_stock_threshold;
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity', '<=', 'low_stock_threshold');
    }
}
