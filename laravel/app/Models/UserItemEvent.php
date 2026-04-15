<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserItemEvent extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'event_type',
        'weight',
        'meta_json',
        'occurred_at',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'meta_json' => 'array',
        'occurred_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
