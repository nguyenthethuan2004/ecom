<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id', 'method', 'amount', 'transaction_id', 'status', 'paid_at', 'raw_response'];

    protected $casts = [
        'amount'       => 'decimal:2',
        'method'       => PaymentMethod::class,
        'paid_at'      => 'datetime',
        'raw_response' => 'array',
    ];

    public function order()   { return $this->belongsTo(Order::class); }
    public function refunds() { return $this->hasMany(Refund::class); }
}
