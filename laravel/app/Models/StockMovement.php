<?php

namespace App\Models;

use App\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['inventory_id', 'supplier_id', 'user_id', 'type', 'quantity', 'unit_cost', 'note'];

    protected $casts = [
        'type'      => StockMovementType::class,
        'unit_cost' => 'decimal:2',
    ];

    public function inventory() { return $this->belongsTo(Inventory::class); }
    public function supplier()  { return $this->belongsTo(Supplier::class); }
    public function user()      { return $this->belongsTo(User::class); }
}
