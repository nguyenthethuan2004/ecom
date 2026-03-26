<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    protected $fillable = ['name', 'code', 'description', 'base_fee', 'is_active'];

    protected $casts = [
        'base_fee'  => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function fees()   { return $this->hasMany(ShippingFee::class); }
    public function orders() { return $this->hasMany(Order::class); }

    public function getFeeForProvince(string $province): float
    {
        $fee = $this->fees()->where('province', $province)->first();
        return $fee?->fee ?? $this->base_fee;
    }

    public function scopeActive($query) { return $query->where('is_active', true); }
}
