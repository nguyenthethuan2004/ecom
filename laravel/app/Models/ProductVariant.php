<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'sku', 'name', 'price', 'cost_price', 'is_active'];

    protected $casts = [
        'price'      => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_active'  => 'boolean',
    ];

    public function product()   { return $this->belongsTo(Product::class); }
    public function inventory() { return $this->hasOne(Inventory::class); }
    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function orderItems(){ return $this->hasMany(OrderItem::class); }

    public function scopeActive($query) { return $query->where('is_active', true); }

    public function getStockAttribute(): int
    {
        return $this->inventory?->quantity ?? 0;
    }
}
