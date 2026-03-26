<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxConfig extends Model
{
    protected $fillable = ['name', 'rate', 'category_id', 'is_active'];

    protected $casts = [
        'rate'      => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function category() { return $this->belongsTo(Category::class); }

    public function getRatePercentAttribute(): float
    {
        return $this->rate * 100;
    }
}
