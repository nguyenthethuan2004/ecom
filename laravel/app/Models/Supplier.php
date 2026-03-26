<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'address', 'note', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function stockMovements() { return $this->hasMany(StockMovement::class); }

    public function scopeActive($query) { return $query->where('is_active', true); }
}
