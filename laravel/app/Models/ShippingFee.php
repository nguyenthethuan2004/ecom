<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingFee extends Model
{
    protected $fillable = ['shipping_method_id', 'province', 'fee'];

    protected $casts = ['fee' => 'decimal:2'];

    public function shippingMethod() { return $this->belongsTo(ShippingMethod::class); }
}
