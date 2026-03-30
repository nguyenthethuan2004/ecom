<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'price',
        'cost_price',
        'is_active',
        'image_path',
    ];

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

    public function getImageUrlAttribute(): ?string
    {
        return PublicStorage::url($this->image_path);
    }
}
