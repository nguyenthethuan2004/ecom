<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id', 'name', 'phone', 'province', 'district', 'ward', 'street', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];

    public function user()   { return $this->belongsTo(User::class); }
    public function orders() { return $this->hasMany(Order::class); }

    public function getFullAddressAttribute(): string
    {
        return "{$this->street}, {$this->ward}, {$this->district}, {$this->province}";
    }
}
