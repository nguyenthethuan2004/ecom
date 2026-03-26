<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_variant_id', 'product_name', 'variant_name',
        'sku', 'quantity', 'price', 'cost_price', 'tax_rate', 'tax_amount',
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'cost_price' => 'decimal:2',
        'tax_rate'   => 'decimal:4',
        'tax_amount' => 'decimal:2',
    ];

    public function order()          { return $this->belongsTo(Order::class); }
    public function productVariant() { return $this->belongsTo(ProductVariant::class); }

    public function getSubtotalAttribute(): float
    {
        return $this->price * $this->quantity;
    }
}
